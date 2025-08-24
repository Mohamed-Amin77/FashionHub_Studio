<?php $__env->startSection('title', 'Product Catalog'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-8 px-4">
    <h1 class="text-3xl font-bold text-center mb-8">Our Products</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white border rounded-lg shadow-md overflow-hidden">
                <div class="h-48 bg-gray-100 flex items-center justify-center">
                    <?php if($product->image): ?>
                        <img src="<?php echo e(asset($product->image)); ?>" alt="<?php echo e($product->name); ?>" class="object-cover h-full w-full">
                    <?php else: ?>
                        <span class="text-gray-400">No Image</span>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <h2 class="text-xl font-semibold mb-1"><?php echo e($product->name); ?></h2>

                    <?php if(!empty($product->category)): ?>
                        <p class="text-sm text-gray-500 mb-1"><?php echo e($product->category); ?></p>
                    <?php endif; ?>

                    <p class="text-gray-700 mb-3">€<?php echo e(number_format($product->price, 2)); ?></p>

                    <a href="<?php echo e(route('products.show', $product->slug)); ?>"
                       class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        View Details
                    </a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="col-span-3 text-center text-gray-500">No products available.</p>
        <?php endif; ?>
    </div>

    <div class="mt-6">
        <?php echo e($products->links()); ?>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/products/index.blade.php ENDPATH**/ ?>