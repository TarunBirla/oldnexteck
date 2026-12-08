@props(['schemas' => [], 'customSchema' => null])

@php
    $payloads = [];
    foreach ($schemas as $item) {
        if (is_array($item) && !empty($item)) {
            if (!isset($item['@context'])) {
                $item['@context'] = 'https://schema.org';
            }
            $payloads[] = $item;
        }
    }

    if (is_string($customSchema) && trim($customSchema) !== '') {
        $validated = \App\Services\SeoService::validateJsonLd($customSchema);
        if ($validated) {
            $payloads[] = $validated;
        }
    } elseif (is_array($customSchema) && !empty($customSchema)) {
        $payloads[] = $customSchema;
    }
@endphp

@foreach($payloads as $schema)
<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endforeach
