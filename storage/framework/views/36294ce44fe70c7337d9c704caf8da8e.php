<?php $__env->startSection('content'); ?>
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Liên hệ
                    <small>Phản hồi</small>
                </h1>
            </div>
            <!-- /.col-lg-12 -->
            <div class="col-lg-7" style="padding-bottom:120px">
                <?php if(count($errors) > 0): ?>
                    <div class="alert alert-danger">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($err); ?><br>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <strong>Nội dung thư của khách hàng</strong>
                    </div>
                    <div class="panel-body">
                        <p><strong>Người gửi:</strong> <?php echo e($contact->name); ?></p>
                        <p><strong>Email:</strong> <?php echo e($contact->email); ?></p>
                        <p><strong>Tiêu đề:</strong> <?php echo e($contact->subject); ?></p>
                        <hr>
                        <p><strong>Lời nhắn:</strong></p>
                        <p><?php echo e($contact->message); ?></p>
                    </div>
                </div>

                <?php if($contact->status == 'replied'): ?>
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <strong>Nội dung đã phản hồi</strong>
                        </div>
                        <div class="panel-body">
                            <?php echo nl2br(e($contact->admin_reply)); ?>

                        </div>
                    </div>
                <?php else: ?>
                    <form action="<?php echo e(route('admin.contactPostReply', $contact->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label>Soạn email phản hồi tới khách hàng:</label>
                            <textarea name="reply_message" class="form-control" rows="10" placeholder="Nhập nội dung email..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Gửi Email Phản Hồi</button>
                        <a href="<?php echo e(route('admin.contactList')); ?>" class="btn btn-default">Quay lại</a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/admin/contact/reply.blade.php ENDPATH**/ ?>