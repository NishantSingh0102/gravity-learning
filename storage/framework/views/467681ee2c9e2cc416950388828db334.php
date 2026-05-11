

<?php $__env->startPush('title'); ?>
<title>Privacy Policy</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#0b0b0b;
    font-family:Arial, Helvetica, sans-serif;
}

/* PAGE */
.privacy-page{
    color:#fff;
    min-height:100vh;
}

/* HERO SECTION */
.privacy-hero{
    position:relative;
    height:420px;
    background:url('<?php echo e(asset("privacy/privacy.jpg")); ?>') center center/cover no-repeat;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
}

.privacy-hero::before{
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(to right, rgba(0,0,0,.85), rgba(0,0,0,.55));
}

.hero-content{
    position:relative;
    z-index:2;
    max-width:800px;
    padding:20px;
}

.hero-content span{
    display:inline-block;
    background:#ffcc00;
    color:#000;
    padding:8px 18px;
    border-radius:30px;
    font-size:14px;
    font-weight:bold;
    margin-bottom:20px;
}

.hero-content h1{
    font-size:55px;
    margin-bottom:15px;
    font-weight:800;
}

.hero-content p{
    color:#ddd;
    font-size:18px;
    line-height:1.8;
}

/* MAIN CARD */
.policy-wrapper{
    max-width:1200px;
    margin:auto;
    margin-top:-70px;
    padding:0 20px 60px;
    position:relative;
    z-index:5;
}

.policy-card{
    background:#151515;
    border:1px solid rgba(255,255,255,.08);
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 20px 60px rgba(0,0,0,.45);
}

/* TOP INFO */
.top-bar{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:1px;
    background:#222;
}

.top-box{
    background:#1c1c1c;
    padding:25px;
    text-align:center;
}

.top-box h3{
    color:#ffcc00;
    font-size:28px;
    margin-bottom:8px;
}

.top-box p{
    color:#bbb;
    font-size:14px;
}

/* CONTENT */
.policy-content{
    padding:45px;
}

.policy-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.policy-item{
    background:#1d1d1d;
    border-radius:18px;
    padding:28px;
    transition:.3s;
    border:1px solid transparent;
}

.policy-item:hover{
    transform:translateY(-5px);
    border-color:#ffcc00;
}

.policy-item h2{
    color:#ffcc00;
    font-size:22px;
    margin-bottom:15px;
}

.policy-item p,
.policy-item li{
    color:#ccc;
    line-height:1.9;
    font-size:15px;
}

.policy-item ul{
    padding-left:18px;
}

/* FOOTER BOX */
.contact-box{
    margin-top:30px;
    background:linear-gradient(135deg,#ffcc00,#ff9900);
    padding:30px;
    border-radius:18px;
    color:#000;
}

.contact-box h2{
    margin-bottom:10px;
    font-size:28px;
}

.contact-box p{
    font-size:16px;
    line-height:1.8;
}

/* MOBILE */
@media(max-width:991px){

.top-bar{
    grid-template-columns:1fr;
}

.policy-grid{
    grid-template-columns:1fr;
}

.hero-content h1{
    font-size:42px;
}

.policy-content{
    padding:25px;
}

}

@media(max-width:600px){

.hero-content h1{
    font-size:32px;
}

.hero-content p{
    font-size:15px;
}

.policy-item{
    padding:20px;
}

}
</style>

<div class="privacy-page">

    
            <!-- HERO -->
            <section class="privacy-hero">
                <div class="hero-content">
                    <span>SECURE & TRUSTED</span>
                    <h1>Privacy Policy</h1>
                    <p>
                        We value your trust. This page explains how your data is collected,
                        used, protected, and managed while using our movie booking platform.
                    </p>
                </div>
            </section>

    <!-- CONTENT -->
    <div class="policy-wrapper">

        <div class="policy-card">

            <!-- TOP BOX -->
            <div class="top-bar">
                <div class="top-box">
                    <h3>100%</h3>
                    <p>Secure Data Process</p>
                </div>

                <div class="top-box">
                    <h3>24/7</h3>
                    <p>User Protection</p>
                </div>

                <div class="top-box">
                    <h3>Safe</h3>
                    <p>Trusted Booking Experience</p>
                </div>
            </div>

            <!-- POLICY -->
            <div class="policy-content">

                <div class="policy-grid">

                    <div class="policy-item">
                        <h2>1. Information We Collect</h2>
                        <ul>
                            <li>Name</li>
                            <li>Email Address</li>
                            <li>Mobile Number</li>
                            <li>Booking History</li>
                            <li>Payment Details (if required)</li>
                        </ul>
                    </div>

                    <div class="policy-item">
                        <h2>2. How We Use Data</h2>
                        <ul>
                            <li>Confirm movie ticket bookings</li>
                            <li>Send notifications & updates</li>
                            <li>Improve website performance</li>
                            <li>Customer support service</li>
                        </ul>
                    </div>

                    <div class="policy-item">
                        <h2>3. Data Security</h2>
                        <p>
                            We implement modern security systems to keep your personal
                            information protected against misuse or unauthorized access.
                        </p>
                    </div>

                    <div class="policy-item">
                        <h2>4. Cookies Policy</h2>
                        <p>
                            Cookies help us improve your browsing experience, remember
                            preferences, and optimize website performance.
                        </p>
                    </div>

                    <div class="policy-item">
                        <h2>5. Third Party Services</h2>
                        <p>
                            We may use secure payment gateways, analytics tools,
                            and email systems to provide better service.
                        </p>
                    </div>

                    <div class="policy-item">
                        <h2>6. User Rights</h2>
                        <p>
                            You may request access, correction, or deletion of your
                            personal information anytime.
                        </p>
                    </div>

                </div>

                <div class="contact-box">
                    <h2>Need Help?</h2>
                    <p>
                        For privacy-related questions, contact our support team anytime.<br>
                        Email: support@yourwebsite.com
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/privacy.blade.php ENDPATH**/ ?>