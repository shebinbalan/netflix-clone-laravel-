
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($videos as $video)
    <url>
        <loc>{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug]) }}</loc>
        <lastmod>{{ $video->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
@endforeach
</urlset>
