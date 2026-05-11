

<?php $__env->startPush('title'); ?>
<title>AI Chat</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<style>
body{
    background:#0f172a;
}

.chat-wrapper{
    max-width:900px;
    margin:30px auto;
    height:80vh;
    display:flex;
    flex-direction:column;
    background:#111827;
    border-radius:16px;
    overflow:hidden;
}

.chat-header{
    background:#1f2937;
    color:white;
    padding:15px;
    font-weight:600;
}

.chat-box{
    flex:1;
    overflow-y:auto;
    padding:20px;
    background:#0b1220;
}

.msg{
    max-width:75%;
    padding:12px 15px;
    margin:10px 0;
    border-radius:10px;
    font-size:14px;
}

.user-msg{
    background:#2563eb;
    color:white;
    margin-left:auto;
}

.ai-msg{
    background:#1f2937;
    color:#e5e7eb;
    margin-right:auto;
}

.chat-input{
    display:flex;
    padding:10px;
    background:#1f2937;
}

.chat-input input{
    flex:1;
    padding:10px;
    border:none;
    outline:none;
    background:#111827;
    color:white;
}

.chat-input button{
    margin-left:10px;
    padding:10px 15px;
    background:#3b82f6;
    color:white;
    border:none;
}
</style>

<div class="chat-wrapper">

    <div class="chat-header">
        🤖 EduZone AI Assistant
    </div>

    <div id="chatBox" class="chat-box">
        <div class="msg ai-msg">👋 Hello! Ask me anything</div>
    </div>

    <div class="chat-input">
        <input type="text" id="message" placeholder="Type message...">
        <button onclick="sendMsg()">Send</button>
    </div>

</div>

<script>
function sendMsg(){

    let msg = document.getElementById("message").value;
    if(!msg.trim()) return;

    let box = document.getElementById("chatBox");

    box.innerHTML += `<div class="msg user-msg">${msg}</div>`;
    document.getElementById("message").value = "";

    let typing = document.createElement("div");
    typing.id = "typing";
    typing.className = "msg ai-msg";
    typing.innerHTML = "⏳ Thinking...";
    box.appendChild(typing);

    box.scrollTop = box.scrollHeight;

    fetch("/user/chat/send", {
        method: "POST", 
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
        },
        body: JSON.stringify({ message: msg })
    })
    .then(res => res.json())
    .then(data => {

        document.getElementById("typing").remove();

        box.innerHTML += `<div class="msg ai-msg">${data.reply}</div>`;
        box.scrollTop = box.scrollHeight;
    })
    .catch(err => {

        if(document.getElementById("typing"))
            document.getElementById("typing").remove();

        box.innerHTML += `<div class="msg ai-msg">⚠️ Error</div>`;
    });
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/chat.blade.php ENDPATH**/ ?>