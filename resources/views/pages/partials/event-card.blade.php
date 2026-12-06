<a class="flex flex-col group bg-card border border-card-line shadow-2xs rounded-xl overflow-hidden hover:shadow-lg focus:outline-hidden focus:shadow-lg transition" href="#">
    <div class="relative pt-[50%] sm:pt-[60%] lg:pt-[80%] rounded-t-xl overflow-hidden">
        <img class="size-full absolute top-0 inset-s-0 object-cover group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out rounded-t-xl" 
        src="{{ $item['image'] }}"
        alt="{{ $item['title'] ?? '' }}"        
        >
    </div>
    <div class="p-4">

        @if (!empty($item['title']))
            <h3 class="mb-6 text-sm font-semibold text-heading uppercase color-primary">{!! $item['title'] !!}</h3>
        @endif  
        
        @if (!empty($item['body']))
            <p class="mt-1 text-muted-foreground-1">{!! $item['body'] !!}</p>
        @endif        
    </div>
</a>