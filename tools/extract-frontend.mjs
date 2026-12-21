// Converts the static front end (drtjteam-frontend/src) into JSON seed data.
// Usage: node tools/extract-frontend.mjs ../drtjteam-frontend
import { readFileSync, writeFileSync, mkdirSync, readdirSync } from 'node:fs';
import { resolve } from 'node:path';

const front = resolve(process.argv[2] || '../drtjteam-frontend');
const src = file => readFileSync(resolve(front, 'src', file), 'utf8');
const out = resolve('database/data');
mkdirSync(out, { recursive: true });

// @@root@@xxx/index.html -> /xxx ; @@root@@assets -> /assets
const links = html => html
  .replace(/@@root@@([^"'\s]*?)\/index\.html/g, (_, p) => '/' + p)
  .replace(/@@root@@index\.html/g, '/')
  .replace(/@@root@@/g, '/')
  .trim();

const routes = JSON.parse(src('routes.json'));
const slugOf = path => decodeURIComponent(path.replace(/^\/|\/$/g, ''));

function between(html, startRe, endMarker) {
  const m = html.match(startRe);
  if (!m) return '';
  const from = m.index + m[0].length;
  const to = html.indexOf(endMarker, from);
  return html.slice(from, to === -1 ? undefined : to);
}

// entry-content inner html, without the trailing clear div
function entryContent(html) {
  let body = between(html, /<div class="entry-content">/, '<footer class="entry-meta">');
  body = body.replace(/<div class="clear"><\/div>\s*<\/div>\s*$/, '');
  return links(body);
}

// featured images from every archive listing
const featured = {};
for (const file of readdirSync(resolve(front, 'src/archives'))) {
  const html = src('archives/' + file);
  const re = /<article class="post-(\d+) post[^>]*>[\s\S]*?<img[^>]*src="([^"]+)"/g;
  let m;
  while ((m = re.exec(html))) featured[m[1]] ??= links(m[2]);
}
for (const file of readdirSync(resolve(front, 'src/pages'))) {
  const html = src('pages/' + file);
  const re = /<div class="aux-col post-(\d+)">[\s\S]*?<img[^>]*src="([^"]+)"/g;
  let m;
  while ((m = re.exec(html))) featured[m[1]] ??= links(m[2]);
}

const posts = [];
const pages = [];
for (const r of routes) {
  if (r.kind === 'posts') {
    const wp = Number((r.bodyClass.match(/postid-(\d+)/) || [])[1]);
    const content = links(src(r.source));
    const firstImg = (content.match(/<img[^>]*src="([^"]+)"/) || [])[1] || null;
    posts.push({
      wp_id: wp,
      slug: slugOf(r.path),
      title: r.fields.heading.trim(),
      published_at: r.fields.datetime,
      style_key: r.styles,
      categories: [...r.fields.articleClass.matchAll(/category-([^\s]+)/g)].map(m => decodeURIComponent(m[1])),
      featured_image: featured[wp] || firstImg,
      body_class: r.bodyClass,
      content,
    });
  } else if (r.kind === 'pages' && r.path !== '/') {
    const html = src(r.source);
    const wp = Number((html.match(/<article id="post-(\d+)"/) || [])[1]) || r.pageId || null;
    pages.push({
      wp_id: wp,
      slug: slugOf(r.path),
      title: r.label.trim(),
      heading: ((html.match(/<h1 class="page-title">([^<]*)/) || [])[1] || r.label).trim(),
      banner: links((html.match(/background-image: url\(([^)]+)\)/) || [])[1] || ''),
      description: r.description || null,
      style_key: r.styles,
      body_class: r.bodyClass,
      embed: !!r.embed,
      book: !!r.book,
      ids: [...html.matchAll(/data-id="([a-z0-9]+)"/g)].slice(0, 3).map(m => m[1]),
      cols: Number((html.match(/aux-de-col(\d)/) || [])[1]) || null,
      content: entryContent(html),
    });
  }
}

posts.sort((a, b) => a.published_at.localeCompare(b.published_at));
writeFileSync(resolve(out, 'posts.json'), JSON.stringify(posts, null, 1));
writeFileSync(resolve(out, 'pages.json'), JSON.stringify(pages, null, 1));
writeFileSync(resolve(out, 'elementor-config.json'), src('config/default.json'));

// css link lists per style key
const styles = {};
for (const file of readdirSync(resolve(front, 'src/partials/styles'))) {
  const key = file.replace(/\.html$/, '');
  styles[key] = [...src('partials/styles/' + file).matchAll(/<link[^>]*>/g)].map(m => m[0].replace(/@@root@@/g, '/'));
}
writeFileSync(resolve(out, 'styles.json'), JSON.stringify(styles, null, 1));

console.log(`posts: ${posts.length}, pages: ${pages.length}, styles: ${Object.keys(styles).length}, featured: ${posts.filter(p => p.featured_image).length}`);
