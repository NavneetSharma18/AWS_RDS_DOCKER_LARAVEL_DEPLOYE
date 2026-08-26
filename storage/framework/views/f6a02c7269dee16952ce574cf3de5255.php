<?php $__env->startSection('content'); ?>
    <div class="max-w-3xl mx-auto p-6 bg-gray-200 shadow-lg rounded-lg">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Create Post</h1>

        <form action="<?php echo e(route('user.posts.store')); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            <!-- Title -->
            <div>
                <input 
                    type="text" 
                    name="title" 
                    placeholder="Title"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Body -->
            <div>
                <textarea 
                    name="body" 
                    rows="5" 
                    placeholder="Body"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                ></textarea>
            </div>

            <!-- Submit Button -->
            <div>
                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300"
                >
                    Save
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/user/posts/create.blade.php ENDPATH**/ ?>