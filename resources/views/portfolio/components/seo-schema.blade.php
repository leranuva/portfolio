@foreach($seoSchema as $schema)
    <script type="application/ld+json">@json($schema)</script>
@endforeach
