<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ArrayExport;
use App\Http\Controllers\Controller;
use App\Support\SiteCache;
use App\Support\Upload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

/**
 * One controller shape for every dashboard list: search, filters, sorting, Excel export,
 * toggle switches, bulk actions, drag ordering and a generated create/edit form.
 *
 * Children describe their columns, filters and form fields as arrays.
 */
abstract class CrudController extends Controller
{
    /** Eloquent model class. */
    protected string $model;

    /** Route name base, e.g. "posts". */
    protected string $name;

    /** Bootstrap icon of the section. */
    protected string $icon = 'bi-list';

    /** Columns matched by the search box (translatable ones are searched in both languages). */
    protected array $searchable = [];

    protected array $with = [];

    protected array $withCount = [];

    protected string $defaultSort = 'id';

    protected string $defaultDir = 'desc';

    /** Boolean columns that can be switched from the list. */
    protected array $toggles = ['is_active'];

    /** Show the SEO card in the form. */
    protected bool $seo = false;

    /** Rows can be reordered by dragging (uses the "sort" column). */
    protected bool $sortable = false;

    protected bool $canCreate = true;

    protected bool $canDelete = true;

    // ---------------------------------------------------------------- definitions

    /** List columns: key, label, type (text|trans|image|toggle|badge|date|datetime|html), sortable, value (closure). */
    abstract protected function columns(): array;

    /** Form fields: name, type, label, trans, required, col, options, help, side, value (closure). */
    abstract protected function fields(?Model $item): array;

    abstract protected function rules(?Model $item): array;

    /** Filters: name, type (select|date_range|boolean), label, options, apply (closure). */
    protected function filters(): array
    {
        return in_array('is_active', $this->toggles, true) ? [$this->activeFilter()] : [];
    }

    /** Extra bulk actions besides delete: key => label. */
    protected function bulkActions(): array
    {
        return in_array('is_active', $this->toggles, true)
            ? ['activate' => __('admin.bulk.activate'), 'deactivate' => __('admin.bulk.deactivate')]
            : [];
    }

    protected function title(): string
    {
        return __("admin.nav.{$this->name}");
    }

    protected function singular(): string
    {
        return __("admin.single.{$this->name}");
    }

    /** Link to the public page of a row, if it has one. */
    protected function frontUrl(Model $item): ?string
    {
        return method_exists($item, 'url') ? $item->url() : null;
    }

    /** Called after the row and its form values are saved (relations, extra files…). */
    protected function afterSave(Model $item, Request $request): void
    {
    }

    protected function newQuery(): Builder
    {
        return $this->model::query()->with($this->with)->withCount($this->withCount);
    }

    // ---------------------------------------------------------------- list

    public function index(Request $request)
    {
        $query = $this->filteredQuery($request);
        $perPage = (int) $request->input('per_page', config('admin.per_page', 20));
        $perPage = in_array($perPage, [10, 20, 50, 100], true) ? $perPage : 20;

        return view('admin.crud.index', [
            'items' => $query->paginate($perPage)->withQueryString(),
            'columns' => $this->columns(),
            'filters' => $this->filters(),
            'bulkActions' => $this->bulkActions(),
            'ctl' => $this->meta(),
            'perPage' => $perPage,
        ]);
    }

    protected function meta(): array
    {
        return [
            'name' => $this->name,
            'title' => $this->title(),
            'singular' => $this->singular(),
            'icon' => $this->icon,
            'searchable' => ! empty($this->searchable),
            'sortable' => $this->sortable,
            'canCreate' => $this->canCreate,
            'canDelete' => $this->canDelete,
            'toggles' => $this->toggles,
            'front' => fn (Model $item) => $this->frontUrl($item),
            'rowActions' => fn (Model $item) => $this->rowActions($item),
        ];
    }

    /** Extra buttons per row: [[url, icon, label], …]. */
    protected function rowActions(Model $item): array
    {
        return [];
    }

    protected function filteredQuery(Request $request): Builder
    {
        $query = $this->newQuery();

        if (($term = trim((string) $request->input('q'))) !== '') {
            $query->where(function (Builder $q) use ($term) {
                $model = new $this->model;
                $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
                foreach ($this->searchable as $column) {
                    if (method_exists($model, 'isTranslatableAttribute') && $model->isTranslatableAttribute($column)) {
                        foreach (['ar', 'en'] as $locale) {
                            // CONVERT: MariaDB returns JSON text as utf8mb3, MySQL as utf8mb4 — same result on both.
                            $q->orWhereRaw("CONVERT(JSON_UNQUOTE(JSON_EXTRACT(`$column`, '$.$locale')) USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE ?", [$like]);
                        }
                    } else {
                        $q->orWhereRaw("`$column` COLLATE utf8mb4_unicode_ci LIKE ?", [$like]);
                    }
                }
                if (ctype_digit($term)) {
                    $q->orWhere($model->getKeyName(), (int) $term);
                }
            });
        }

        foreach ($this->filters() as $filter) {
            $name = $filter['name'];
            if (($filter['type'] ?? 'select') === 'date_range') {
                $column = $filter['column'] ?? $name;
                if ($from = $request->date($name.'_from')) {
                    $query->where($column, '>=', $from->startOfDay());
                }
                if ($to = $request->date($name.'_to')) {
                    $query->where($column, '<=', $to->endOfDay());
                }

                continue;
            }
            $value = $request->input($name);
            if ($value === null || $value === '') {
                continue;
            }
            isset($filter['apply']) ? $filter['apply']($query, $value) : $query->where($name, $value);
        }

        $sort = $request->input('sort', $this->defaultSort);
        $dir = $request->input('dir', $this->defaultDir) === 'asc' ? 'asc' : 'desc';
        $sortable = collect($this->columns())->filter(fn ($c) => ! empty($c['sortable']))->keyBy('key');
        if ($sortable->has($sort)) {
            $column = $sortable[$sort]['sort_column'] ?? $sort;
            ($sortable[$sort]['type'] ?? null) === 'trans'
                ? $query->orderByRaw("CONVERT(JSON_UNQUOTE(JSON_EXTRACT(`$column`, '$.ar')) USING utf8mb4) COLLATE utf8mb4_unicode_ci $dir")
                : $query->orderBy($column, $dir);
        } elseif ($this->sortable) {
            $query->orderBy('sort')->orderBy('id');
        } else {
            $query->orderBy($this->defaultSort, $this->defaultDir);
        }

        return $query;
    }

    // ---------------------------------------------------------------- form

    public function create()
    {
        abort_unless($this->canCreate, 404);

        return $this->form(null);
    }

    public function edit(int $id)
    {
        return $this->form($this->find($id));
    }

    protected function form(?Model $item)
    {
        return view('admin.crud.form', [
            'item' => $item,
            'fields' => $this->fields($item),
            'ctl' => $this->meta(),
            'seo' => $this->seo,
            'frontUrl' => $item ? $this->frontUrl($item) : null,
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($this->canCreate, 404);
        $item = new $this->model;
        $this->save($item, $request);

        return $this->afterSubmit($request, $item, __('admin.saved_created', ['item' => $this->singular()]));
    }

    public function update(Request $request, int $id)
    {
        $item = $this->find($id);
        $this->save($item, $request);

        return $this->afterSubmit($request, $item, __('admin.saved_updated', ['item' => $this->singular()]));
    }

    protected function afterSubmit(Request $request, Model $item, string $message)
    {
        if ($request->input('after') === 'new' && $this->canCreate) {
            return redirect()->route("admin.{$this->name}.create")->with('success', $message);
        }
        if ($request->input('after') === 'stay') {
            return redirect()->route("admin.{$this->name}.edit", $item->getKey())->with('success', $message);
        }

        return redirect()->route("admin.{$this->name}.index")->with('success', $message);
    }

    protected function find(int $id): Model
    {
        return $this->model::query()->findOrFail($id);
    }

    protected function allFields(?Model $item): array
    {
        $fields = array_values(array_filter($this->fields($item), fn ($f) => ($f['type'] ?? 'text') !== 'heading'));
        if ($this->seo) {
            $fields = array_merge($fields, self::seoFields());
        }

        return $fields;
    }

    public static function seoFields(): array
    {
        return [
            ['name' => 'meta_title', 'type' => 'text', 'trans' => true],
            ['name' => 'meta_description', 'type' => 'textarea', 'trans' => true],
            ['name' => 'meta_keywords', 'type' => 'text', 'trans' => true],
            ['name' => 'og_image', 'type' => 'image'],
            ['name' => 'noindex', 'type' => 'toggle'],
        ];
    }

    protected function save(Model $item, Request $request): void
    {
        $fields = $this->allFields($item);
        $rules = $this->rules($item->exists ? $item : null);
        $labels = [];
        foreach ($fields as $field) {
            $label = self::label($field);
            if (in_array($field['type'] ?? 'text', ['image', 'file'], true)) {
                $rules[$field['name'].'_file'] ??= 'nullable|'.($field['type'] === 'image' ? Upload::IMAGE_RULE : Upload::FILE_RULE);
                $labels[$field['name'].'_file'] = $label;
            }
            if (! empty($field['trans'])) {
                $labels[$field['name'].'.ar'] = $label.' ('.__('admin.lang.ar').')';
                $labels[$field['name'].'.en'] = $label.' ('.__('admin.lang.en').')';
                $rules[$field['name'].'.*'] ??= 'nullable|string';
            }
            $labels[$field['name']] = $label;
        }
        if ($this->seo) {
            $rules += ['meta_title.*' => 'nullable|string|max:255', 'meta_description.*' => 'nullable|string|max:500', 'meta_keywords.*' => 'nullable|string|max:500'];
        }
        $request->validate($rules, [], $labels);

        DB::transaction(function () use ($item, $request, $fields) {
            foreach ($fields as $field) {
                if (! empty($field['virtual'])) {
                    continue;
                }
                $this->assign($item, $field, $request);
            }
            $this->beforeSave($item, $request);
            $item->save();
            $this->afterSave($item, $request);
        });
        SiteCache::flush();
    }

    protected function beforeSave(Model $item, Request $request): void
    {
    }

    protected function assign(Model $item, array $field, Request $request): void
    {
        $name = $field['name'];
        $type = $field['type'] ?? 'text';

        switch ($type) {
            case 'toggle':
                $item->$name = $request->boolean($name);
                break;
            case 'image':
            case 'file':
                if ($request->hasFile($name.'_file')) {
                    $item->$name = Upload::store($request->file($name.'_file'));
                } elseif ($request->boolean($name.'_remove')) {
                    $item->$name = null;
                } else {
                    $item->$name = $request->input($name) ?: null;
                }
                break;
            case 'password':
                if ($request->filled($name)) {
                    $item->$name = $request->input($name);
                }
                break;
            case 'number':
                $item->$name = $request->filled($name) ? $request->input($name) + 0 : ($field['default'] ?? null);
                break;
            case 'multiselect':
                break; // relations are saved in afterSave()
            case 'datetime':
                // The form field shows minutes only: keep the original seconds when the minute is unchanged,
                // so editing an old article does not move its publish time.
                $value = $request->input($name);
                $old = $item->getOriginal($name);
                if ($value && $old && \Illuminate\Support\Carbon::parse($old)->format('Y-m-d\TH:i') === \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i')) {
                    break;
                }
                $item->$name = $value ?: null;
                break;
            default:
                if (! empty($field['trans'])) {
                    $values = array_filter((array) $request->input($name, []), fn ($v) => $v !== null && $v !== '');
                    $values = array_intersect_key($values, array_flip(['ar', 'en']));
                    if ($values) {
                        $item->replaceTranslations($name, $values);
                    } else {
                        // A real NULL (not {"ar":null}) when every language is empty
                        $item->setRawAttributes(array_merge($item->getAttributes(), [$name => null]));
                    }
                } else {
                    $value = $request->input($name);
                    $item->$name = $value === '' ? null : $value;
                }
        }
    }

    public static function label(array $field): string
    {
        $label = $field['label'] ?? "admin.f.{$field['name']}";

        return str_starts_with($label, 'admin.') ? __($label) : $label;
    }

    // ---------------------------------------------------------------- row actions

    public function destroy(Request $request, int $id)
    {
        abort_unless($this->canDelete, 404);
        $item = $this->find($id);
        if ($error = $this->cannotDelete($item)) {
            return $this->respond($request, false, $error);
        }
        $item->delete();
        SiteCache::flush();

        return $this->respond($request, true, __('admin.deleted', ['item' => $this->singular()]));
    }

    /** Return a message to block deleting a row. */
    protected function cannotDelete(Model $item): ?string
    {
        return null;
    }

    public function toggle(Request $request, int $id, string $field)
    {
        abort_unless(in_array($field, $this->toggles, true), 404);
        $item = $this->find($id);
        $item->$field = $request->has('value') ? $request->boolean('value') : ! $item->$field;
        $item->save();
        SiteCache::flush();

        return response()->json([
            'ok' => true,
            'value' => (bool) $item->$field,
            'message' => $item->$field ? __('admin.toggled_on') : __('admin.toggled_off'),
        ]);
    }

    public function bulk(Request $request)
    {
        $request->validate(['ids' => 'required|array|min:1', 'ids.*' => 'integer', 'action' => 'required|string']);
        $items = $this->model::query()->whereKey($request->input('ids'))->get();
        $action = $request->input('action');
        $done = 0;

        foreach ($items as $item) {
            if ($action === 'delete') {
                if (! $this->canDelete || $this->cannotDelete($item)) {
                    continue;
                }
                $item->delete();
            } elseif (in_array($action, ['activate', 'deactivate'], true) && in_array('is_active', $this->toggles, true)) {
                $item->is_active = $action === 'activate';
                $item->save();
            } elseif (! $this->bulkCustom($item, $action)) {
                continue;
            }
            $done++;
        }
        SiteCache::flush();

        return back()->with($done ? 'success' : 'warning', __('admin.bulk.done', ['count' => $done]));
    }

    /** Handle a child-specific bulk action; return true when the row changed. */
    protected function bulkCustom(Model $item, string $action): bool
    {
        return false;
    }

    public function sort(Request $request)
    {
        abort_unless($this->sortable, 404);
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);
        foreach (array_values($request->input('ids')) as $index => $id) {
            $this->model::query()->whereKey($id)->update(['sort' => $index + 1]);
        }
        SiteCache::flush();

        return response()->json(['ok' => true, 'message' => __('admin.sorted')]);
    }

    protected function respond(Request $request, bool $ok, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $ok, 'message' => $message], $ok ? 200 : 422);
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }

    // ---------------------------------------------------------------- export

    protected function exportColumns(): array
    {
        return array_values(array_filter($this->columns(), fn ($c) => ($c['type'] ?? 'text') !== 'image' && empty($c['no_export'])));
    }

    public function export(Request $request)
    {
        $columns = $this->exportColumns();
        $rows = [];
        $this->filteredQuery($request)->chunk(500, function ($chunk) use (&$rows, $columns) {
            foreach ($chunk as $item) {
                $rows[] = array_map(fn ($c) => self::plainValue($item, $c), $columns);
            }
        });
        $headings = array_map(fn ($c) => $c['label'], $columns);
        $file = $this->name.'-'.now()->format('Y-m-d-His').'.xlsx';

        return Excel::download(new ArrayExport($headings, $rows, app()->getLocale() === 'ar'), $file);
    }

    /** Text value of a column for Excel. */
    public static function plainValue(Model $item, array $column)
    {
        if (isset($column['export'])) {
            return $column['export']($item);
        }
        $value = isset($column['value']) ? $column['value']($item) : data_get($item, $column['key']);
        $type = $column['type'] ?? 'text';

        return match (true) {
            $type === 'toggle' => $value ? __('admin.yes') : __('admin.no'),
            $type === 'badge' && isset($column['options']) => $column['options'][$value] ?? $value,
            $value instanceof \DateTimeInterface => $value->format($type === 'date' ? 'Y-m-d' : 'Y-m-d H:i'),
            is_array($value) => implode(', ', $value),
            default => is_string($value) ? trim(html_entity_decode(strip_tags($value))) : $value,
        };
    }

    // ---------------------------------------------------------------- helpers for children

    protected function activeFilter(): array
    {
        return ['name' => 'is_active', 'label' => __('admin.f.status'), 'options' => ['1' => __('admin.active'), '0' => __('admin.inactive')]];
    }

    protected function activeColumn(): array
    {
        return ['key' => 'is_active', 'label' => __('admin.f.is_active'), 'type' => 'toggle', 'sortable' => true];
    }

    /** Validation closure: the slug must be free across pages, posts and news (they share the root URL space). */
    protected function uniqueSlug(?Model $item): \Closure
    {
        return function (string $attribute, $value, \Closure $fail) use ($item) {
            foreach ([\App\Models\Page::class, \App\Models\Post::class, \App\Models\News::class] as $class) {
                $query = $class::query()->where('slug', $value);
                if ($item && $item instanceof $class) {
                    $query->whereKeyNot($item->getKey());
                }
                if ($query->exists()) {
                    $fail(__('admin.slug_taken'));

                    return;
                }
            }
            if (in_array($value, ['en', 'search', 'category', 'author', 'feed', 'page', config('admin.path'), 'assets', 'uploads', 'vendor', 'sitemap.xml', 'robots.txt'], true)) {
                $fail(__('admin.slug_reserved'));
            }
        };
    }

    /** Fill an empty slug from the Arabic (or English) title. */
    protected function slugFrom(Model $item, Request $request, string $source = 'title'): void
    {
        $slug = Upload::slug($request->input('slug'));
        if ($slug === '') {
            $text = $request->input("$source.ar") ?: $request->input("$source.en") ?: $request->input($source);
            $slug = Upload::slug(is_array($text) ? reset($text) : $text) ?: $this->name.'-'.time();
        }
        $base = $slug;
        $n = 2;
        while ($this->slugExists($slug, $item)) {
            $slug = $base.'-'.$n++;
        }
        $item->slug = $slug;
    }

    protected function slugExists(string $slug, Model $item): bool
    {
        $shared = [\App\Models\Page::class, \App\Models\Post::class, \App\Models\News::class];
        $classes = in_array($this->model, $shared, true) ? $shared : [$this->model];
        foreach ($classes as $class) {
            $exists = $class::query()->where('slug', $slug)
                ->when($item->exists && $item instanceof $class, fn ($q) => $q->whereKeyNot($item->getKey()))->exists();
            if ($exists) {
                return true;
            }
        }

        return false;
    }
}
