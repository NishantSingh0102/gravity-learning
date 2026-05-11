<h2>New Contact Message</h2>

<p><strong>Name:</strong> <?php echo e($data['name']); ?></p>
<p><strong>Email:</strong> <?php echo e($data['email']); ?></p>
<p><strong>Phone:</strong> <?php echo e($data['phone'] ?? ''); ?></p>
<p><strong>Purpose:</strong> <?php echo e($data['purpose'] ?? ''); ?></p>
<p><strong>Message:</strong></p>
<p><?php echo e($data['message']); ?></p><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/emails/contact.blade.php ENDPATH**/ ?>