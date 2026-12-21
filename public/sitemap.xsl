<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform" xmlns:s="http://www.sitemaps.org/schemas/sitemap/0.9">
<xsl:output method="html" encoding="UTF-8"/>
<xsl:template match="/">
<html dir="auto"><head><meta charset="UTF-8"/><title>XML Sitemap</title>
<style>body{font-family:Cairo,Tahoma,sans-serif;margin:2rem;color:#162e38}h1{color:#1aa439}table{border-collapse:collapse;width:100%}td,th{border-bottom:1px solid #e3e8ea;padding:.5rem;text-align:start;font-size:14px}th{background:#162e38;color:#fff}a{color:#162e38}</style></head>
<body><h1>XML Sitemap</h1>
<p>This sitemap is generated automatically and is read by Google, Bing and other search engines.</p>
<table><tr><th>URL</th><th>Last modified</th></tr>
<xsl:for-each select="s:sitemapindex/s:sitemap"><tr><td><a href="{s:loc}"><xsl:value-of select="s:loc"/></a></td><td><xsl:value-of select="s:lastmod"/></td></tr></xsl:for-each>
<xsl:for-each select="s:urlset/s:url"><tr><td><a href="{s:loc}"><xsl:value-of select="s:loc"/></a></td><td><xsl:value-of select="s:lastmod"/></td></tr></xsl:for-each>
</table></body></html>
</xsl:template>
</xsl:stylesheet>
