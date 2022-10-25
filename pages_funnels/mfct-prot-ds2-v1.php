<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" >
<style>
  @charset "utf-8";
@import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
@import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css");
@import url('https://fonts.googleapis.com/css2?family=Special+Elite&display=swap');
* {
	font-family: 'Roboto', sans-serif;
}

a {
    text-decoration: none;
}

a:hover {
	color: #f9eeee;
}

.logo img{
    width: 290px;
}
.mainstepbox
{
    display: flex;
    justify-content: center;
}
.stp
{
    margin: 5px 25px;
    padding: 5px 20px;
    border-radius: 5px;
}
.stp p{
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}
.stp i{
    color: rgb(54, 108, 204);
}
.stepbox-1
{
    background-color: rgb(249, 249, 246);
    color: rgb(0, 0, 0);
}
.stepbox-2
{
    background-color: rgb(228, 59, 44);
    color: #fff;
}
.stepbox-3
{
    background-color: rgb(136, 136, 136);
  
    color: rgb(96, 96, 96);
}
.title-area h1
{
    font-size: 38px;
    color: rgb(255, 255, 255);
    font-weight: 700;
}
.title-area p
{
    font-size: 23px;
    color: rgb(255, 255, 255);
  
}
.video-sec p{
    display: none;
}

.video-sec .text-rightt {
	padding: 0 0 0 580px;
}

.hero-sec
{
background-color: rgb(96, 96, 96);
}
.sec-2
{
    background-color: rgb(242, 242, 242);
    padding-bottom: 90px;
}
.title-info h2
{
    color: rgb(228, 59, 44);
    font-size: 38px;
    font-weight: 700;
}
.title-info p
{
    font-size: 23px;
    font-weight: 700;
    color: #000;
}

.content-sec {
	font-weight: 400;
	outline: none;
    max-width: 100%;
    background-color: rgb(255, 255, 255);
	box-shadow: 0 1px 5px rgb(0 0 0 / 10%);
	padding: 50px;
    margin: 40px auto 0px;
    border-radius: 5px;
}
.content-sec p{
    font-size: 18px;
	font-weight: 400;
    color: rgb(0, 0, 0);
}
.content-sec h3{
    font-size: 28px;
    color: rgb(228, 59, 44);
    font-weight: 700;
    font-family: 'Special Elite', cursive!important;
}
.btn-cls
{
    color: rgb(255, 255, 255);
    font-weight: 600;
    background-color: rgb(1, 116, 199);
    font-size: 20px;
    box-shadow: inset 0 1px 0 rgb(255 255 255 / 20%);
    display: inline-block;
    width: 100%;
    padding: 10px;
    border: 1px solid rgba(0,0,0,0.2);
}
.btn-cls:hover {
    box-shadow: inset 0 2px 2px 0 rgb(255 255 255 / 22%), 0 233px 233px 0 rgb(255 255 255 / 12%) inset;
	text-decoration:none;
}
.btn-cls .elButtonMain
{
    font-size: 20px;
    font-weight: 600;
}
.btn-cls .elButtonSub
{
    opacity: 0.7;
    font-weight: normal;
    font-size: 14px;
}
.no-thanks-link
{
    color: rgb(204, 54, 54);
    font-size: 16px;
    display: inline-block;
}
.no-thanks-link:hover{
    color: rgb(204, 54, 54);
    text-decoration: underline;
}
.red-text
{
    background-color: rgb(204, 0, 0);
    padding: 13px;
   
    
}
.red-text p{
    font-size: 28px;
    color:#fff ;
    font-family: 'Special Elite', cursive!important;
    margin: 0;
    line-height: 35px;
    font-weight: 900;
}
.yellow-box
{
    background-color: rgb(255, 228, 149);
}
.yellow-box p{
    margin: 0;
    font-size: 17px;
    margin-left: 15px;
}
.btn-div-btm
{
    background-color: rgb(255, 255, 255);
    padding: 25px;
    box-shadow: 0 1px 5px rgb(0 0 0 / 10%);
    border-radius: 5px;
}
.white-bdr-top
{
    border-top: 5px solid #fff;
    width: 120px;
    margin: auto;
}
.main-footer
{
    padding: 50px 0;
  
    background-color: rgb(0, 0, 0)
}
.foot-list 
{
    margin: 0;
    padding: 0;
    list-style: none;
}
.foot-list li span
{
    color: rgb(255, 255, 255);
    font-size: 20px;
    font-weight: 700;
}
.copyright
{
    color: rgba(255, 255, 255, 0.42);
    font-size: 16px;
    margin-bottom: 0;
}
.red-txt
{
    color: rgb(255, 20, 0);
    font-weight: 700;
    font-size: 22px;
    text-align: right;
}
.deskt
{
    display: block;
}
.mobss
{
    display: none;
}
@media screen and (max-width: 768px) {
.red-txt {
    color: rgb(255, 20, 0)!important;
    font-weight: 700!important;
    font-size: 16px!important;
    text-align: center!important;
}	
	
.title-area h1 {
    font-size: 22px;
  
    margin-bottom: 0;

}
.deskt
{
    display: none;
}
.mobss
{
    display: block;
}
.video-sec iframe
{
    height: auto;
}
.content-sec {
    padding: 40px 20px;
}
	
.mainstepbox {
    display: block;
}
	
.title-area p {
    font-size: 18px;
}

.video-sec .text-rightt { 
	padding: 0;
}
}

.no-thanks-link
{
    padding: 0 20px;
}
	
	.vid-sec-pd
	{
		padding:0 225px;
	}
	
</style>
<section class="hero-sec pt-3 pb-5">
<div class="container">
<div class="row justify-content-center mt-2">
<div class="col-md-12">
<div class="mainstepbox">
<div class="stepbox-1 stp">
<p><i class="fa fa-check-square-o"></i> Step 1: eBook</p>
</div>
<div class="stepbox-2 stp">
<p> 2: Customize</p>
</div>
<div class="stepbox-3 stp">
<p> 3: Customize</p>
</div>
<div class="stepbox-3 stp">
<p>  4: Order Complete</p>
</div>
</div>
<div class="title-area text-center mt-3 mb-4">
<h1>Try Our Premium Protein For Free... </h1>
</div>
<div class="video-sec text-center">
<div class="text-rightt"><span class="red-txt" >Click To Turn On The Sound</span></div>
	
	<div class="deskt vid-sec-pd">
		<div id="vidalytics_embed_rSrdYYOhAQhcM4qa" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_rSrdYYOhAQhcM4qa', 'https://quick.vidalytics.com/embeds/t4218U2g/rSrdYYOhAQhcM4qa/');
</script>

	</div>
	<div class="mobss">
		<div id="X8I1fbE0CRzP4CLt" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'X8I1fbE0CRzP4CLt', 'https://quick.vidalytics.com/embeds/t4218U2g/X8I1fbE0CRzP4CLt/player.settings.json');
</script>

	</div>
	
	
</div>
</div>
</div>
</div>
</section>

<section class="sec-2 pt-5">
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="title-info text-center">
                <div class="deskt">
                <h2>Here's Your Chance To Try Our Premium Protein <br>Absolutely Free...</h2>
            </div>
            <div class="mobss">
                <h2>Here's Your Chance To Try Our Premium Protein Absolutely Free...</h2>
            </div>
            </div>
        </div>
    </div>
<div class="row justify-content-center">
<div class="col-md-9">
<div class="content-sec">
<p>Dear M-Factor Book Owner<br>
From: The laptop of DC Fawcett<br>
Re: Welcome to The M-Factor</p>
<p>it looks like you’re not looking to use any kind of protein or amino acids on your M-Factor journey. But, I have to tell you, I think you’re making a big mistake. </p>
<p>And here’s why…research shows that eating high-quality protein has a MAJOR influence on several of your hunger hormones. Especially one called ghrelin. Ghrelin is a hormone that makes you hungry. The higher it is, the hungrier you get. Protein lowers ghrelin levels while at the same time raising other hormones that make you feel full.</p>
<p>It really is the perfect weight loss food. And as I mentioned, PROLEAN is the perfect source of protein. Each serving delivers 25 grams of high-quality protein. And it’s absolutely delicious. </p>

<h3 class="mt-4 mb-4 text-center">Burn More Calories At Rest</h3>
<p>Another huge benefit of adding PROLEAN to your diet is something called the thermic effect of food. That measures how many calories your body burns during digestion. Protein has a 30% thermic effect, carbs have less than 10%, and fat is around 3%, what that means is that for every 100 calories of protein you eat, you only end up with 70 usable calories. The more protein you eat, the more calories you burn. 
</p>
<p>So adding a high-quality protein source like PROLEAN to your diet is a super simple and super smart way to increase weight loss. Plus, high-quality protein helps you build muscle, enhances recovery between workouts, eliminates cravings, and keeps you feeling full longer.</p>
<p>That’s why today, I want to offer you the ability to test drive PROLEAN, absolutely free. After the trial period, every month, we’ll send you a new container of PROLEAN so you can continue to keep your metabolism revved up with a delicious, high-quality protein source without any interruption. The monthly subscription is just $49 plus $4.95 shipping and handling. If you’re not happy with PROLEAN for any reason, simply email us or call us to cancel your subscription within 14 days from today, and your subscription and charges will be canceled immediately. </p>
<p>Just click the button below, and our warehouse will immediately send your FREE trial container of PROLEAN. I can’t wait for you to try it. Its so Delicious, You’re going to love it!</p>

<div class="btn-div mt-5">
    <a href="#" class="btn-cls text-center">
        <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
	<div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-oc-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
<div class=" pt-5">
<h3 class="text-center">You'll Save On Ignite Month After Month</h3>
<p>The monthly subscription is just $49 plus $4.95 shipping and handling. </p>
</div>
</div>
<div class="red-text text-center">
<p>60-day money-back guarantee.</p>
</div>
<div class="yellow-box mt-2">
    <div class="row align-items-center">
   <div class="col-md-3">
    <img src="/img/m-fact-guarantee.webp" alt="" class="img-fluid">
   </div>
   <div class="col-md-9">
<p class="">If you’re not happy with PROLEAN for any reason, simply email us or call us to cancel your subscription within 14 days from today, and your subscription and charges will be canceled immediately. Just click the button below this and our warehouse will send your free container of PROLEAN right away. Just tell me where to send it. </p>

</div>
   </div>
</div>

</div>

<div class="container">
    <div class="row">
        <div class="col-md-12 p-0">
            <div class="btn-div-btm mt-4">
                <a href="#" class="btn-cls text-center">
                    <div>
                    <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
                </div>
                </a>
              <div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-oc-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

    </section>

    <footer class="main-footer">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-12">
                    <div class="white-bdr-top"></div>
                    <ul class="foot-list mt-3">
                        <li><span> TERMS | PRIVACY</span></li>
                    </ul>
                    <p class="copyright mt-4">All rights reserved</p>
                </div>
            </div>
        </div>
    </footer>
  
    <!---------------- //SECTION : 2----------------->
