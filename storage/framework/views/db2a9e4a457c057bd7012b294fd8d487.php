<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'show' => 'showModal',
    'title' => '',
    'maxWidth' => 'max-w-lg'
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'show' => 'showModal',
    'title' => '',
    'maxWidth' => 'max-w-lg'
]); ?>
<?php foreach (array_filter(([
    'show' => 'showModal',
    'title' => '',
    'maxWidth' => 'max-w-lg'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div x-show="<?php echo e($show); ?>" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy-950/60 backdrop-blur-sm"
    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">

    <div class="bg-white rounded-[24px] shadow-2xl border border-sand-300 w-full <?php echo e($maxWidth); ?> p-6 relative overflow-hidden max-h-[90vh] overflow-y-auto transform transition-all"
        @click.away="<?php echo e($show); ?> = false">
        
        <!-- Header Modal -->
        <div class="flex items-center justify-between mb-6 pb-3 border-b border-sand-200">
            <?php if($title): ?>
                <h3 class="text-base font-black text-navy-800 tracking-tight"><?php echo e($title); ?></h3>
            <?php elseif(isset($header)): ?>
                <?php echo e($header); ?>

            <?php endif; ?>
            <button type="button" @click="<?php echo e($show); ?> = false"
                class="w-8 h-8 rounded-full bg-sand-100 hover:bg-coral-50 hover:text-coral-600 text-sand-500 font-bold text-base flex items-center justify-center transition-all duration-200 active:scale-90">
                &times;
            </button>
        </div>

        <!-- Body / Slot Modal -->
        <div>
            <?php echo e($slot); ?>

        </div>
    </div>
</div>
<?php /**PATH /home/dini/Sites/seapedia/resources/views/components/modal.blade.php ENDPATH**/ ?>