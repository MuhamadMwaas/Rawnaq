@props(['title', 'tone' => 'light'])

{{-- عنوان قسم مركزي بشرطات زخرفية — تصميم أناقة --}}
<div {{ $attributes->merge(['class' => 'flex items-center justify-center gap-3']) }} data-reveal>
    <span class="h-px w-7 {{ $tone === 'dark' ? 'bg-cream/40' : 'bg-ink/25' }}" aria-hidden="true"></span>
    <h2 class="text-xl font-extrabold sm:text-2xl {{ $tone === 'dark' ? 'text-cream' : 'text-ink' }}">{{ $title }}</h2>
    <span class="h-px w-7 {{ $tone === 'dark' ? 'bg-cream/40' : 'bg-ink/25' }}" aria-hidden="true"></span>
</div>
