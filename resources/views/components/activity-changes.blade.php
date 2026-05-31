@php
    $changes = $getState();
@endphp

<div class="space-y-3">
    @if (empty($changes))
        <p class="text-sm text-gray-400 italic">—</p>
    @else
    @foreach ($changes as $field => $change)
        @if (in_array($field, ['image_path', 'avatar', 'image']))
            @php
                $oldUrl = $change['old'] ?? '';
                $newUrl = $change['new'] ?? '';
                if ($oldUrl && ! str_contains($oldUrl, '://') && ! str_starts_with($oldUrl, '/')) {
                    $oldUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($oldUrl);
                }
                if ($newUrl && ! str_contains($newUrl, '://') && ! str_starts_with($newUrl, '/')) {
                    $newUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($newUrl);
                }
                if ($oldUrl && str_starts_with($oldUrl, '/images/')) {
                    $oldUrl = asset($oldUrl);
                }
                if ($newUrl && str_starts_with($newUrl, '/images/')) {
                    $newUrl = asset($newUrl);
                }
            @endphp
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">{{ ucfirst(str_replace('_', ' ', $field)) }}</p>
                <div class="flex gap-4">
                    <div class="flex-1">
                        <p class="text-xs text-gray-400 mb-1">Old</p>
                        @if ($oldUrl)
                            <img src="{{ $oldUrl }}" class="h-28 w-full object-cover rounded border">
                        @else
                            <p class="text-xs text-gray-400 italic">None</p>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="text-xs text-gray-400 mb-1">New</p>
                        @if ($newUrl)
                            <img src="{{ $newUrl }}" class="h-28 w-full object-cover rounded border border-primary-500">
                        @else
                            <p class="text-xs text-gray-400 italic">None</p>
                        @endif
                    </div>
                </div>
            </div>
        @elseif (str_starts_with($field, '_'))
            <div class="text-sm">
                <span class="font-medium">🔑 {{ ucfirst(str_replace('_', ' ', ltrim($field, '_'))) }}</span>
                <span class="text-gray-400 ml-2">changed</span>
            </div>
        @else
            <div class="text-sm">
                <span class="font-medium text-gray-600">{{ ucfirst(str_replace('_', ' ', $field)) }}:</span>
                <code class="text-gray-500 line-through">{{ $change['old'] ?? '—' }}</code>
                <span class="text-gray-300 mx-1">→</span>
                <code class="text-gray-800">{{ $change['new'] ?? '—' }}</code>
            </div>
        @endif
    @endforeach
    @endif
</div>
