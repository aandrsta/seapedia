<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'href' => '#',
    'label' => 'Kembali'
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'href' => '#',
    'label' => 'Kembali'
]); ?>
<?php foreach (array_filter(([
    'href' => '#',
    'label' => 'Kembali'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<a href="<?php echo e($href); ?>"
    <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-sand-100/80 hover:bg-sand-200 text-teal-700 hover:text-teal-800 font-bold text-xs rounded-xl shadow-xs border border-sand-300/60 transition-all duration-200 active:scale-95 group'])); ?>>
    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
    </svg>
    <span><?php echo e($slot->isEmpty() ? $label : $slot); ?></span>
</a>
<?php /**PATH /home/dini/Sites/seapedia/resources/views/components/back-button.blade.php ENDPATH**/ ?>