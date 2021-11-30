		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
 		<meta http-equiv="content-language" content="en-us">
 		<meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no">
 		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@300;400;500;700&display=swap" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet"> 
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
 		<link rel="stylesheet" type="text/css" href="{{ 'animations.css' | asset_url }}">
		
	    <link href="{{ 'KonexyBoldExpanded.woff2' | asset_url }}" rel="stylesheet"> 
	    <link href="{{ 'KonexyBoldExpanded.woff' | asset_url }}" rel="stylesheet"> 
		

<style>
	/*animations*/

/******************
* Bounce in right *
*******************/


.animated { 
    -webkit-animation-duration: 1s; 
    animation-duration: 1s; 
    -webkit-animation-fill-mode: both; 
    animation-fill-mode: both; 
} 
.slow{
     -webkit-animation-duration: 1.5s; 
    animation-duration: 1.5s; 
    -webkit-animation-fill-mode: both; 
    animation-fill-mode: both; 
}
.slower{
     -webkit-animation-duration: 2s; 
    animation-duration: 2s; 
    -webkit-animation-fill-mode: both; 
    animation-fill-mode: both; 
}
.slowest{
     -webkit-animation-duration: 3s; 
    animation-duration: 3s; 
    -webkit-animation-fill-mode: both; 
    animation-fill-mode: both; 
}

/* Added by Andy Meetan */
.delay-250 {
    -webkit-animation-delay:0.25s;
    -moz-animation-delay:0.25s;
    -o-animation-delay:0.25s;
    animation-delay:0.25s;
}
.delay-500 {
    -webkit-animation-delay:0.5s;
    -moz-animation-delay:0.5s;
    -o-animation-delay:0.5s;
    animation-delay:0.5s;
}
.delay-750 {
    -webkit-animation-delay:0.75s;
    -moz-animation-delay:0.75s;
    -o-animation-delay:0.75s;
    animation-delay:0.75s;
}
.delay-1000 {
    -webkit-animation-delay:1.0s;
    -moz-animation-delay:1.0s;
    -o-animation-delay:1.0s;
    animation-delay:1.0s;
}
.delay-1250 {
    -webkit-animation-delay:1.25s;
    -moz-animation-delay:1.25s;
    -o-animation-delay:1.25s;
    animation-delay:1.25s;
}
.delay-1500 {
    -webkit-animation-delay:1.5s;
    -moz-animation-delay:1.5s;
    -o-animation-delay:1.5s;
    animation-delay:1.5s;
}
.delay-1750 {
    -webkit-animation-delay:1.75s;
    -moz-animation-delay:1.75s;
    -o-animation-delay:1.75s;
    animation-delay:1.75s;
}
.delay-2000 {
    -webkit-animation-delay:2.0s;
    -moz-animation-delay:2.0s;
    -o-animation-delay:2.0s;
    animation-delay:2.0s;
}
.delay-2500 {
    -webkit-animation-delay:2.5s;
    -moz-animation-delay:2.5s;
    -o-animation-delay:2.5s;
    animation-delay:2.5s;
}
.delay-2000 {
    -webkit-animation-delay:2.0s;
    -moz-animation-delay:2.0s;
    -o-animation-delay:2.0s;
    animation-delay:2.0s;
}
.delay-2500 {
    -webkit-animation-delay:2.5s;
    -moz-animation-delay:2.5s;
    -o-animation-delay:2.5s;
    animation-delay:2.5s;
}
.delay-3000 {
    -webkit-animation-delay:3.0s;
    -moz-animation-delay:3.0s;
    -o-animation-delay:3.0s;
    animation-delay:3.0s;
}
.delay-3500 {
    -webkit-animation-delay:3.5s;
    -moz-animation-delay:3.5s;
    -o-animation-delay:3.5s;
    animation-delay:3.5s;
}

.bounceInRight, .bounceInLeft, .bounceInUp, .bounceInDown{
    opacity:0;
    -webkit-transform: translateX(400px); 
    transform: translateX(400px); 
}
.fadeInRight, .fadeInLeft, .fadeInUp, .fadeInDown{
    opacity:0;
    -webkit-transform: translateX(400px); 
    transform: translateX(400px); 
}

.flipInX, .flipInY, .rotateIn, .rotateInUpLeft, .rotateInUpRight, .rotateInDownLeft, .rotateDownUpRight, .rollIn{
    opacity:0;
}

.lightSpeedInRight, .lightSpeedInLeft{
    opacity:0;
    -webkit-transform: translateX(400px); 
    transform: translateX(400px); 
}

/***********
* bounceIn *
************/
@-webkit-keyframes bounceIn { 
    0% { 
        opacity: 0; 
        -webkit-transform: scale(.3); 
    } 

    50% { 
        opacity: 1; 
        -webkit-transform: scale(1.05); 
    } 

    70% { 
        -webkit-transform: scale(.9); 
    } 

    100% { 
         -webkit-transform: scale(1); 
    } 
} 

@keyframes bounceIn { 
    0% { 
        opacity: 0; 
        transform: scale(.3); 
    } 

    50% { 
        opacity: 1; 
        transform: scale(1.05); 
    } 

    70% { 
        transform: scale(.9); 
    } 

    100% { 
        transform: scale(1); 
    } 
} 

.bounceIn.go { 
    -webkit-animation-name: bounceIn; 
    animation-name: bounceIn; 
}

/****************
* bounceInRight *
****************/

@-webkit-keyframes bounceInRight { 
    0% { 
        opacity: 0; 
        
        -webkit-transform: translateX(400px); 
    } 
    60% { 
        
        -webkit-transform: translateX(-30px); 
    } 
    80% { 
        -webkit-transform: translateX(10px); 
    } 
    100% {
    opacity: 1;
     
        -webkit-transform: translateX(0); 
    } 
} 

@keyframes bounceInRight { 
    0% { 
        opacity: 0; 
        
        transform: translateX(400px); 
    } 
    60% { 
        
        transform: translateX(-30px); 
    } 
    80% { 
        transform: translateX(10px); 
    } 
    100% {
    opacity: 1;
     
        transform: translateX(0); 
    } 
} 


.bounceInRight.go { 
    -webkit-animation-name: bounceInRight; 
    animation-name: bounceInRight; 
}

/******************
* Bounce in left *
*******************/

@-webkit-keyframes bounceInLeft { 
    0% { 
        opacity: 0; 
        
        -webkit-transform: translateX(-400px); 
    } 
    60% { 
       
        -webkit-transform: translateX(30px); 
    } 
    80% { 
        -webkit-transform: translateX(-10px); 
    } 
    100% {
        opacity: 1;
         
        -webkit-transform: translateX(0); 
    } 
} 

@keyframes bounceInLeft { 
    0% { 
        opacity: 0; 
        
        transform: translateX(-400px); 
    } 
    60% { 
       
        transform: translateX(30px); 
    } 
    80% { 
        transform: translateX(-10px); 
    } 
    100% {
        opacity: 1;
         
        transform: translateX(0); 
    } 
} 

.bounceInLeft.go { 
    -webkit-animation-name: bounceInLeft; 
    animation-name: bounceInLeft; 
}

/******************
* Bounce in up *
*******************/

@-webkit-keyframes bounceInUp { 
    0% { 
        opacity: 0; 
        
        -webkit-transform: translateY(400px); 
    } 
    60% { 
       
        -webkit-transform: translateY(-30px); 
    } 
    80% { 
        -webkit-transform: translateY(10px); 
    } 
    100% {
        opacity: 1;
         
        -webkit-transform: translateY(0); 
    } 
} 

@keyframes bounceInUp { 
    0% { 
        opacity: 0; 
        
        transform: translateY(400px); 
    } 
    60% { 
       
        transform: translateY(-30px); 
    } 
    80% { 
        transform: translateY(10px); 
    } 
    100% {
        opacity: 1;
         
        transform: translateY(0); 
    } 
} 

.bounceInUp.go { 
    -webkit-animation-name: bounceInUp; 
    animation-name: bounceInUp; 
}


/******************
* Bounce in down *
*******************/

@-webkit-keyframes bounceInDown { 
    0% { 
        opacity: 0; 
        
        -webkit-transform: translateY(-400px); 
    } 
    60% { 
       
        -webkit-transform: translateY(30px); 
    } 
    80% { 
        -webkit-transform: translateY(-10px); 
    } 
    100% {
        opacity: 1;
         
        -webkit-transform: translateY(0); 
    } 
} 

@keyframes bounceInDown { 
    0% { 
        opacity: 0; 
        
        transform: translateY(-400px); 
    } 
    60% { 
       
        transform: translateY(30px); 
    } 
    80% { 
        transform: translateY(-10px); 
    } 
    100% {
        opacity: 1;
         
        transform: translateY(0); 
    } 
} 

.bounceInDown.go { 
    -webkit-animation-name: bounceInDown; 
    animation-name: bounceInDown; 
}


/**********
* Fade In *
**********/ 
@-webkit-keyframes fadeIn { 
    0% {opacity: 0;} 
    100% {opacity: 1;
        display:block;} 
} 
@keyframes fadeIn { 
    0% {opacity: 0;} 
    100% {opacity: 1;
        display:block;} 
}
.fadeIn{
    opacity:0;
}
.fadeIn.go { 
    -webkit-animation-name: fadeIn; 
    animation-name: fadeIn; 
}

/**********
* Grow in *
***********/

@-webkit-keyframes growIn { 
    0% { 
        -webkit-transform: scale(0.2); 
        opacity:0;
    } 
    50% { 
        -webkit-transform: scale(1.2); 
        
    } 
    100% { 
        -webkit-transform: scale(1); 
        opacity:1;
    } 
} 
@keyframes growIn { 
    0% { 
        transform: scale(0.2); 
        opacity:0;
    } 
    50% { 
        transform: scale(1.2); 
        
    } 
    100% { 
        transform: scale(1); 
        opacity:1;
    } 
} 
.growIn { 

    -webkit-transform: scale(0.2);
    transform: scale(0.2);
    opacity:0;
}
.growIn.go{
    -webkit-animation-name: growIn; 
    animation-name: growIn; 
}

/********
* Shake *
********/
@-webkit-keyframes shake { 
    0%, 100% {-webkit-transform: translateX(0);} 
    10%, 30%, 50%, 70%, 90% {-webkit-transform: translateX(-10px);} 
    20%, 40%, 60%, 80% {-webkit-transform: translateX(10px);} 
} 
@keyframes shake { 
    0%, 100% {transform: translateX(0);} 
    10%, 30%, 50%, 70%, 90% {transform: translateX(-10px);} 
    20%, 40%, 60%, 80% {transform: translateX(10px);} 
} 
.shake.go { 
    -webkit-animation-name: shake; 
    animation-name: shake; 
}

/********
* ShakeUp *
********/
@-webkit-keyframes shakeUp { 
    0%, 100% {-webkit-transform: translateY(0);} 
    10%, 30%, 50%, 70%, 90% {-webkit-transform: translateY(-10px);} 
    20%, 40%, 60%, 80% {-webkit-transform: translateY(10px);} 
} 
@keyframes shakeUp { 
    0%, 100% {transform: translateY(0);} 
    10%, 30%, 50%, 70%, 90% {transform: translateY(-10px);} 
    20%, 40%, 60%, 80% {transform: translateY(10px);} 
} 
.shakeUp.go { 
    -webkit-animation-name: shakeUp; 
    animation-name: shakeUp; 
}

/*************
* FadeInLeft *
*************/

@-webkit-keyframes fadeInLeft { 
    0% { 
        opacity: 0; 
        -webkit-transform: translateX(-400px); 
    } 
    50%{
       opacity: 0.3; 
    }
    100% { 
        opacity: 1; 
        -webkit-transform: translateX(0); 
    } 
} 
@keyframes fadeInLeft { 
    0% { 
        opacity: 0; 
        transform: translateX(-400px); 
    } 
    50%{
       opacity: 0.3; 
    }
    100% { 
        opacity: 1; 
        transform: translateX(0); 
    } 
} 
.fadeInLeft{ 
    opacity: 0; 
    -webkit-transform: translateX(-400px); 
    transform: translateX(-400px);
}
.fadeInLeft.go { 
    -webkit-animation-name: fadeInLeft; 
    animation-name: fadeInLeft; 
}


/*************
* FadeInRight *
*************/

@-webkit-keyframes fadeInRight { 
    0% { 
        opacity: 0; 
        -webkit-transform: translateX(400px); 
    } 
    50%{
       opacity: 0.3; 
    }
    100% { 
        opacity: 1; 
        -webkit-transform: translateX(0); 
    } 
} 
@keyframes fadeInRight { 
    0% { 
        opacity: 0; 
        transform: translateX(400px); 
    } 
    50%{
       opacity: 0.3; 
    }
    100% { 
        opacity: 1; 
        transform: translateX(0); 
    } 
} 
.fadeInRight{ 
    opacity: 0; 
    -webkit-transform: translateX(400px); 
    transform: translateX(400px);
}
.fadeInRight.go { 
    -webkit-animation-name: fadeInRight; 
    animation-name: fadeInRight; 
}

/*************
* FadeInUp *
*************/

@-webkit-keyframes fadeInUp { 
    0% { 
        opacity: 0; 
        -webkit-transform: translateY(400px); 
    } 
    50%{
       opacity: 0.3; 
    }
    100% { 
        opacity: 1; 
        -webkit-transform: translateY(0); 
    } 
} 
@keyframes fadeInUp { 
    0% { 
        opacity: 0; 
        transform: translateY(400px); 
    } 
    50%{
       opacity: 0.3; 
    }
    100% { 
        opacity: 1; 
        transform: translateY(0); 
    } 
} 
.fadeInUp{ 
    opacity: 0; 
    -webkit-transform: translateY(400px); 
    transform: translateY(400px);
}
.fadeInUp.go { 
    -webkit-animation-name: fadeInUp; 
    animation-name: fadeInUp; 
}

/*************
* FadeInDown *
*************/

@-webkit-keyframes fadeInDown { 
    0% { 
        opacity: 0; 
        -webkit-transform: translateY(-400px); 
    } 
    50%{
       opacity: 0.3; 
    }
    100% { 
        opacity: 1; 
        -webkit-transform: translateY(0); 
    } 
} 
@keyframes fadeInDown { 
    0% { 
        opacity: 0; 
        transform: translateY(-400px); 
    } 
    50%{
       opacity: 0.3; 
    }
    100% { 
        opacity: 1; 
        transform: translateY(0); 
    } 
} 
.fadeInDown{ 
    opacity: 0; 
    -webkit-transform: translateY(-400px); 
    transform: translateY(-400px);
}
.fadeInDown.go { 
    -webkit-animation-name: fadeInDown; 
    animation-name: fadeInDown; 
}

/*****************
* rotateIn *
*****************/
@-webkit-keyframes rotateIn { 
    0% { 
        -webkit-transform-origin: center center; 
        -webkit-transform: rotate(-200deg); 
        opacity: 0; 
    } 
    100% { 
        -webkit-transform-origin: center center; 
        -webkit-transform: rotate(0); 
        opacity: 1; 
    } 
} 
@keyframes rotateIn { 
    0% { 
        transform-origin: center center; 
        transform: rotate(-200deg); 
        opacity: 0; 
    } 
    100% { 
        transform-origin: center center; 
        transform: rotate(0); 
        opacity: 1; 
    } 
} 
.rotateIn.go { 
    -webkit-animation-name: rotateIn; 
    animation-name: rotateIn; 
}

/*****************
* rotateInUpLeft *
*****************/

@-webkit-keyframes rotateInUpLeft { 
    0% { 
        -webkit-transform-origin: left bottom; 
        -webkit-transform: rotate(90deg); 
        opacity: 0; 
    } 
    100% { 
        -webkit-transform-origin: left bottom; 
        -webkit-transform: rotate(0); 
        opacity: 1; 
    } 
} 
@keyframes rotateInUpLeft { 
    0% { 
        transform-origin: left bottom; 
        transform: rotate(90deg); 
        opacity: 0; 
    } 
    100% { 
        transform-origin: left bottom; 
        transform: rotate(0); 
        opacity: 1; 
    } 
} 
.rotateInUpLeft.go { 
    -webkit-animation-name: rotateInUpLeft; 
    animation-name: rotateInUpLeft; 
}

/*******************
* rotateInDownLeft *
*******************/
@-webkit-keyframes rotateInDownLeft { 
    0% { 
        -webkit-transform-origin: left bottom; 
        -webkit-transform: rotate(-90deg); 
        opacity: 0; 
    } 
    100% { 
        -webkit-transform-origin: left bottom; 
        -webkit-transform: rotate(0); 
        opacity: 1; 
    } 
} 
@keyframes rotateInDownLeft { 
    0% { 
        transform-origin: left bottom; 
        transform: rotate(-90deg); 
        opacity: 0; 
    } 
    100% { 
        transform-origin: left bottom; 
        transform: rotate(0); 
        opacity: 1; 
    } 
} 
.rotateInDownLeft.go { 
    -webkit-animation-name: rotateInDownLeft; 
    animation-name: rotateInDownLeft; 
}

/******************
* rotateInUpRight *
*******************/

@-webkit-keyframes rotateInUpRight { 
    0% { 
        -webkit-transform-origin: right bottom; 
        -webkit-transform: rotate(-90deg); 
        opacity: 0; 
    } 
    100% { 
        -webkit-transform-origin: right bottom; 
        -webkit-transform: rotate(0); 
        opacity: 1; 
    } 
} 
@keyframes rotateInUpRight { 
    0% { 
        transform-origin: right bottom; 
        transform: rotate(-90deg); 
        opacity: 0; 
    } 
    100% { 
        transform-origin: right bottom; 
        transform: rotate(0); 
        opacity: 1; 
    } 
} 
.rotateInUpRight.go { 
    -webkit-animation-name: rotateInUpRight; 
    animation-name: rotateInUpRight; 
}

/********************
* rotateInDownRight *
********************/

@-webkit-keyframes rotateInDownRight { 
    0% { 
        -webkit-transform-origin: right bottom; 
        -webkit-transform: rotate(90deg); 
        opacity: 0; 
    } 
    100% { 
        -webkit-transform-origin: right bottom; 
        -webkit-transform: rotate(0); 
        opacity: 1; 
    } 
} 
@keyframes rotateInDownRight { 
    0% { 
        transform-origin: right bottom; 
        transform: rotate(90deg); 
        opacity: 0; 
    } 
    100% { 
        transform-origin: right bottom; 
        transform: rotate(0); 
        opacity: 1; 
    } 
} 
.rotateInDownRight.go { 
    -webkit-animation-name: rotateInDownRight; 
    animation-name: rotateInDownRight; 
}

/*********
* rollIn *
**********/

@-webkit-keyframes rollIn { 
    0% { opacity: 0; -webkit-transform: translateX(-100%) rotate(-120deg); } 
    100% { opacity: 1; -webkit-transform: translateX(0px) rotate(0deg); } 
} 
@keyframes rollIn { 
    0% { opacity: 0; transform: translateX(-100%) rotate(-120deg); } 
    100% { opacity: 1; transform: translateX(0px) rotate(0deg); } 
} 
.rollIn.go { 
    -webkit-animation-name: rollIn; 
    animation-name: rollIn; 
}

/*********
* wiggle *
**********/

@-webkit-keyframes wiggle { 
    0% { -webkit-transform: skewX(9deg); } 
    10% { -webkit-transform: skewX(-8deg); } 
    20% { -webkit-transform: skewX(7deg); } 
    30% { -webkit-transform: skewX(-6deg); } 
    40% { -webkit-transform: skewX(5deg); } 
    50% { -webkit-transform: skewX(-4deg); } 
    60% { -webkit-transform: skewX(3deg); } 
    70% { -webkit-transform: skewX(-2deg); } 
    80% { -webkit-transform: skewX(1deg); } 
    90% { -webkit-transform: skewX(0deg); } 
    100% { -webkit-transform: skewX(0deg); } 
} 
@keyframes wiggle { 
    0% { transform: skewX(9deg); } 
    10% { transform: skewX(-8deg); } 
    20% { transform: skewX(7deg); } 
    30% { transform: skewX(-6deg); } 
    40% { transform: skewX(5deg); } 
    50% { transform: skewX(-4deg); } 
    60% { transform: skewX(3deg); } 
    70% { transform: skewX(-2deg); } 
    80% { transform: skewX(1deg); } 
    90% { transform: skewX(0deg); } 
    100% { transform: skewX(0deg); } 
} 
.wiggle.go { 
    -webkit-animation-name: wiggle; 
    animation-name: wiggle; 
    -webkit-animation-timing-function: ease-in; 
    animation-timing-function: ease-in; 
} 

/********
* swing *
*********/

@-webkit-keyframes swing { 
    20%, 40%, 60%, 80%, 100% { -webkit-transform-origin: top center; } 
    20% { -webkit-transform: rotate(15deg); } 
    40% { -webkit-transform: rotate(-10deg); } 
    60% { -webkit-transform: rotate(5deg); } 
    80% { -webkit-transform: rotate(-5deg); } 
    100% { -webkit-transform: rotate(0deg); } 
} 
@keyframes swing { 
    20% { transform: rotate(15deg); } 
    40% { transform: rotate(-10deg); } 
    60% { transform: rotate(5deg); } 
    80% { transform: rotate(-5deg); } 
    100% { transform: rotate(0deg); } 
} 
.swing.go { 
    -webkit-transform-origin: top center; 
    transform-origin: top center; 
    -webkit-animation-name: swing; 
    animation-name: swing; 
}

/*******
* tada *
********/

@-webkit-keyframes tada { 
    0% {-webkit-transform: scale(1);} 
    10%, 20% {-webkit-transform: scale(0.9) rotate(-3deg);} 
    30%, 50%, 70%, 90% {-webkit-transform: scale(1.1) rotate(3deg);} 
    40%, 60%, 80% {-webkit-transform: scale(1.1) rotate(-3deg);} 
    100% {-webkit-transform: scale(1) rotate(0);} 
} 
@keyframes tada { 
    0% {transform: scale(1);} 
    10%, 20% {transform: scale(0.9) rotate(-3deg);} 
    30%, 50%, 70%, 90% {transform: scale(1.1) rotate(3deg);} 
    40%, 60%, 80% {transform: scale(1.1) rotate(-3deg);} 
    100% {transform: scale(1) rotate(0);} 
} 
.tada.go { 
    -webkit-animation-name: tada; 
    animation-name: tada; 
}

/*********
* wobble *
**********/

@-webkit-keyframes wobble { 
  0% { -webkit-transform: translateX(0%); } 
  15% { -webkit-transform: translateX(-25%) rotate(-5deg); } 
  30% { -webkit-transform: translateX(20%) rotate(3deg); } 
  45% { -webkit-transform: translateX(-15%) rotate(-3deg); } 
  60% { -webkit-transform: translateX(10%) rotate(2deg); } 
  75% { -webkit-transform: translateX(-5%) rotate(-1deg); } 
  100% { -webkit-transform: translateX(0%); } 
} 
@keyframes wobble { 
  0% { transform: translateX(0%); } 
  15% { transform: translateX(-25%) rotate(-5deg); } 
  30% { transform: translateX(20%) rotate(3deg); } 
  45% { transform: translateX(-15%) rotate(-3deg); } 
  60% { transform: translateX(10%) rotate(2deg); } 
  75% { transform: translateX(-5%) rotate(-1deg); } 
  100% { transform: translateX(0%); } 
} 
.wobble.go { 
    -webkit-animation-name: wobble; 
    animation-name: wobble; 
}

/********
* pulse *
*********/

@-webkit-keyframes pulse { 
    0% { -webkit-transform: scale(1); } 
    50% { -webkit-transform: scale(1.1); } 
    100% { -webkit-transform: scale(1); } 
} 
@keyframes pulse { 
    0% { transform: scale(1); } 
    50% { transform: scale(1.1); } 
    100% { transform: scale(1); } 
} 
.pulse.go { 
    -webkit-animation-name: pulse; 
    animation-name: pulse; 
}

/***************
* lightSpeedInRight *
****************/
@-webkit-keyframes lightSpeedInRight { 
   0% { -webkit-transform: translateX(100%) skewX(-30deg); opacity: 0; } 
    60% { -webkit-transform: translateX(-20%) skewX(30deg); opacity: 1; } 
    80% { -webkit-transform: translateX(0%) skewX(-15deg); opacity: 1; } 
    100% { -webkit-transform: translateX(0%) skewX(0deg); opacity: 1; } 
} 
@keyframes lightSpeedInRight { 
    0% { transform: translateX(100%) skewX(-30deg); opacity: 0; } 
    60% { transform: translateX(-20%) skewX(30deg); opacity: 1; } 
    80% { transform: translateX(0%) skewX(-15deg); opacity: 1; } 
    100% { transform: translateX(0%) skewX(0deg); opacity: 1; } 
} 
.lightSpeedInRight.go { 
    -webkit-animation-name: lightSpeedInRight; 
    animation-name: lightSpeedInRight; 
    -webkit-animation-timing-function: ease-out; 
    animation-timing-function: ease-out; 
} 

/***************
* lightSpeedInLeft *
****************/
@-webkit-keyframes lightSpeedInLeft { 
   0% { -webkit-transform: translateX(-100%) skewX(30deg); opacity: 0; } 
    60% { -webkit-transform: translateX(20%) skewX(-30deg); opacity: 1; } 
    80% { -webkit-transform: translateX(0%) skewX(15deg); opacity: 1; } 
    100% { -webkit-transform: translateX(0%) skewX(0deg); opacity: 1; } 
} 
@keyframes lightSpeedInLeft { 
    0% { transform: translateX(-100%) skewX(30deg); opacity: 0; } 
    60% { transform: translateX(20%) skewX(-30deg); opacity: 1; } 
    80% { transform: translateX(0%) skewX(15deg); opacity: 1; } 
    100% { transform: translateX(0%) skewX(0deg); opacity: 1; } 
} 
.lightSpeedInLeft.go { 
    -webkit-animation-name: lightSpeedInLeft; 
    animation-name: lightSpeedInLeft; 
    -webkit-animation-timing-function: ease-out; 
    animation-timing-function: ease-out; 
} 


/*******
* Flip *
*******/
@-webkit-keyframes flip { 
    0% { 
        -webkit-transform: perspective(400px) rotateY(0); 
        -webkit-animation-timing-function: ease-out; 
    } 
    40% { 
        -webkit-transform: perspective(400px) translateZ(150px) rotateY(170deg); 
        -webkit-animation-timing-function: ease-out; 
    } 
    50% { 
        -webkit-transform: perspective(400px) translateZ(150px) rotateY(190deg) scale(1); 
        -webkit-animation-timing-function: ease-in; 
    } 
    80% { 
        -webkit-transform: perspective(400px) rotateY(360deg) scale(.95); 
        -webkit-animation-timing-function: ease-in; 
    } 
    100% { 
        -webkit-transform: perspective(400px) scale(1); 
        -webkit-animation-timing-function: ease-in; 
    } 
}
@keyframes flip { 
    0% { 
        transform: perspective(400px) rotateY(0); 
        animation-timing-function: ease-out; 
    } 
    40% { 
        transform: perspective(400px) translateZ(150px) rotateY(170deg); 
        animation-timing-function: ease-out; 
    } 
    50% { 
        transform: perspective(400px) translateZ(150px) rotateY(190deg) scale(1); 
        animation-timing-function: ease-in; 
    } 
    80% { 
        transform: perspective(400px) rotateY(360deg) scale(.95); 
        animation-timing-function: ease-in; 
    } 
    100% { 
        transform: perspective(400px) scale(1); 
        animation-timing-function: ease-in; 
    } 
} 
.flip.go { 
    -webkit-backface-visibility: visible !important; 
    -webkit-animation-name: flip; 
    backface-visibility: visible !important; 
    animation-name: flip; 
}

/**********
* flipInX *
**********/
@-webkit-keyframes flipInX { 
    0% { 
        -webkit-transform: perspective(400px) rotateX(90deg); 
        opacity: 0; 
    } 
    40% { 
        -webkit-transform: perspective(400px) rotateX(-10deg); 
    } 
    70% { 
        -webkit-transform: perspective(400px) rotateX(10deg); 
    } 
    100% { 
        -webkit-transform: perspective(400px) rotateX(0deg); 
        opacity: 1; 
    } 
} 
@keyframes flipInX { 
    0% { 
        transform: perspective(400px) rotateX(90deg); 
        opacity: 0; 
    } 
    40% { 
        transform: perspective(400px) rotateX(-10deg); 
    } 
    70% { 
        transform: perspective(400px) rotateX(10deg); 
    } 
    100% { 
        transform: perspective(400px) rotateX(0deg); 
        opacity: 1; 
    } 
} 
.flipInX.go { 
    -webkit-backface-visibility: visible !important; 
    -webkit-animation-name: flipInX; 
    backface-visibility: visible !important; 
    animation-name: flipInX; 
}

/**********
* flipInY *
**********/

@-webkit-keyframes flipInY { 
    0% { 
        -webkit-transform: perspective(400px) rotateY(90deg); 
        opacity: 0; 
    } 
    40% { 
        -webkit-transform: perspective(400px) rotateY(-10deg); 
    } 
    70% { 
        -webkit-transform: perspective(400px) rotateY(10deg); 
    } 
    100% { 
        -webkit-transform: perspective(400px) rotateY(0deg); 
        opacity: 1; 
    } 
} 
@keyframes flipInY { 
    0% { 
        transform: perspective(400px) rotateY(90deg); 
        opacity: 0; 
    } 
    40% { 
        transform: perspective(400px) rotateY(-10deg); 
    } 
    70% { 
        transform: perspective(400px) rotateY(10deg); 
    } 
    100% { 
        transform: perspective(400px) rotateY(0deg); 
        opacity: 1; 
    } 
} 
.flipInY.go { 
    -webkit-backface-visibility: visible !important; 
    -webkit-animation-name: flipInY; 
    backface-visibility: visible !important; 
    animation-name: flipInY; 
}

/*****************
* Out animations *
*****************/


/************
* bounceOut *
*************/
@-webkit-keyframes bounceOut { 
    0% { 
        -webkit-transform: scale(1); 
    } 
    25% { 
        -webkit-transform: scale(.95); 
    } 
    50% { 
        opacity: 1; 
        -webkit-transform: scale(1.1); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: scale(.3); 
    } 
} 
@keyframes bounceOut { 
    0% { 
        transform: scale(1); 
    } 
    25% { 
        transform: scale(.95); 
    } 
    50% { 
        opacity: 1; 
        transform: scale(1.1); 
    } 
    100% { 
        opacity: 0; 
        transform: scale(.3); 
    } 
} 
.bounceOut.goAway { 
    -webkit-animation-name: bounceOut; 
    animation-name: bounceOut; 
}

/************
* bounceOutUp *
*************/
@-webkit-keyframes bounceOutUp { 
    0% { 
        -webkit-transform: translateY(0); 
    } 
    20% { 
        opacity: 1; 
        -webkit-transform: translateY(20px); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: translateY(-2000px); 
    } 
} 
@keyframes bounceOutUp { 
    0% { 
        transform: translateY(0); 
    } 
    20% { 
        opacity: 1; 
        transform: translateY(20px); 
    } 
    100% { 
        opacity: 0; 
        transform: translateY(-2000px); 
    } 
} 
.bounceOutUp.goAway { 
    -webkit-animation-name: bounceOutUp; 
    animation-name: bounceOutUp; 
}

/************
* bounceOutDown *
*************/
@-webkit-keyframes bounceOutDown { 
    0% { 
        -webkit-transform: translateY(0); 
    } 
    20% { 
        opacity: 1; 
        -webkit-transform: translateY(-20px); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: translateY(2000px); 
    } 
} 
@keyframes bounceOutDown { 
    0% { 
        transform: translateY(0); 
    } 
    20% { 
        opacity: 1; 
        transform: translateY(-20px); 
    } 
    100% { 
        opacity: 0; 
        transform: translateY(2000px); 
    } 
} 
.bounceOutDown.goAway { 
    -webkit-animation-name: bounceOutDown; 
    animation-name: bounceOutDown; 
}


/************
* bounceOutLeft *
*************/
@-webkit-keyframes bounceOutLeft { 
    0% { 
        -webkit-transform: translateX(0); 
    } 
    20% { 
        opacity: 1; 
        -webkit-transform: translateX(20px); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: translateX(-2000px); 
    } 
} 
@keyframes bounceOutLeft { 
    0% { 
        transform: translateX(0); 
    } 
    20% { 
        opacity: 1; 
        transform: translateX(20px); 
    } 
    100% { 
        opacity: 0; 
        transform: translateX(-2000px); 
    } 
} 
.bounceOutLeft.goAway { 
    -webkit-animation-name: bounceOutLeft; 
    animation-name: bounceOutLeft; 
}

/************
* bounceOutRight *
*************/
@-webkit-keyframes bounceOutRight { 
    0% { 
        -webkit-transform: translateX(0); 
    } 
    20% { 
        opacity: 1; 
        -webkit-transform: translateX(-20px); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: translateX(2000px); 
    } 
} 
@keyframes bounceOutRight { 
    0% { 
        transform: translateX(0); 
    } 
    20% { 
        opacity: 1; 
        transform: translateX(-20px); 
    } 
    100% { 
        opacity: 0; 
        transform: translateX(2000px); 
    } 
} 
.bounceOutRight.goAway { 
    -webkit-animation-name: bounceOutRight; 
    animation-name: bounceOutRight; 
}

/************
* fadeOut *
*************/
@-webkit-keyframes fadeOut { 
    0% {opacity: 1;} 
    100% {opacity: 0;} 
} 
@keyframes fadeOut { 
    0% {opacity: 1;} 
    100% {opacity: 0;} 
} 
.fadeOut.goAway { 
    -webkit-animation-name: fadeOut; 
    animation-name: fadeOut; 
}

/************
* fadeOutUp *
*************/
@-webkit-keyframes fadeOutUp { 
    0% { 
        opacity: 1; 
        -webkit-transform: translateY(0); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: translateY(-2000px); 
    } 
} 
@keyframes fadeOutUp { 
    0% { 
        opacity: 1; 
        transform: translateY(0); 
    } 
    100% { 
        opacity: 0; 
        transform: translateY(-2000px); 
    } 
} 
.fadeOutUp.goAway { 
    -webkit-animation-name: fadeOutUp; 
    animation-name: fadeOutUp; 
}

/************
* fadeOutDown *
*************/
@-webkit-keyframes fadeOutDown { 
    0% { 
        opacity: 1; 
        -webkit-transform: translateY(0); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: translateY(2000px); 
    } 
} 
@keyframes fadeOutDown { 
    0% { 
        opacity: 1; 
        transform: translateY(0); 
    } 
    100% { 
        opacity: 0; 
        transform: translateY(2000px); 
    } 
} 
.fadeOutDown.goAway { 
    -webkit-animation-name: fadeOutDown; 
    animation-name: fadeOutDown; 
}

/************
* fadeOutLeft *
*************/
@-webkit-keyframes fadeOutLeft { 
    0% { 
        opacity: 1; 
        -webkit-transform: translateX(0); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: translateX(-2000px); 
    } 
} 
@keyframes fadeOutLeft { 
    0% { 
        opacity: 1; 
        transform: translateX(0); 
    } 
    100% { 
        opacity: 0; 
        transform: translateX(-2000px); 
    } 
} 
.fadeOutLeft.goAway { 
    -webkit-animation-name: fadeOutLeft; 
    animation-name: fadeOutLeft; 
}

/************
* fadeOutRight *
*************/
@-webkit-keyframes fadeOutRight { 
    0% { 
        opacity: 1; 
        -webkit-transform: translateX(0); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: translateX(2000px); 
    } 
} 
@keyframes fadeOutRight { 
    0% { 
        opacity: 1; 
        transform: translateX(0); 
    } 
    100% { 
        opacity: 0; 
        transform: translateX(2000px); 
    } 
} 
.fadeOutRight.goAway { 
    -webkit-animation-name: fadeOutRight; 
    animation-name: fadeOutRight; 
}
/************
* flipOutX *
*************/
@-webkit-keyframes flipOutX { 
    0% { 
        -webkit-transform: perspective(400px) rotateX(0deg); 
        opacity: 1; 
    } 
    100% { 
        -webkit-transform: perspective(400px) rotateX(90deg); 
        opacity: 0; 
    } 
} 
@keyframes flipOutX { 
    0% { 
        transform: perspective(400px) rotateX(0deg); 
        opacity: 1; 
    } 
    100% { 
        transform: perspective(400px) rotateX(90deg); 
        opacity: 0; 
    } 
} 
.flipOutX.goAway { 
    -webkit-animation-name: flipOutX; 
    -webkit-backface-visibility: visible !important; 
    animation-name: flipOutX; 
    backface-visibility: visible !important; 
}

/************
* flipOutY *
*************/
@-webkit-keyframes flipOutY { 
    0% { 
        -webkit-transform: perspective(400px) rotateY(0deg); 
        opacity: 1; 
    } 
    100% { 
        -webkit-transform: perspective(400px) rotateY(90deg); 
        opacity: 0; 
    } 
} 
@keyframes flipOutY { 
    0% { 
        transform: perspective(400px) rotateY(0deg); 
        opacity: 1; 
    } 
    100% { 
        transform: perspective(400px) rotateY(90deg); 
        opacity: 0; 
    } 
} 
.flipOutY { 
    -webkit-backface-visibility: visible !important; 
    -webkit-animation-name: flipOutY; 
    backface-visibility: visible !important; 
    animation-name: flipOutY; 
}

/************
* lightSpeedOutRight *
*************/
@-webkit-keyframes lightSpeedOutRight { 
    0% { -webkit-transform: translateX(0%) skewX(0deg); opacity: 1; } 
    100% { -webkit-transform: translateX(100%) skewX(-30deg); opacity: 0; } 
} 
@keyframes lightSpeedOutRight { 
    0% { transform: translateX(0%) skewX(0deg); opacity: 1; } 
    100% { transform: translateX(100%) skewX(-30deg); opacity: 0; } 
} 
.lightSpeedOutRight.goAway { 
    -webkit-animation-name: lightSpeedOutRight; 
    animation-name: lightSpeedOutRight; 
    -webkit-animation-timing-function: ease-in; 
    animation-timing-function: ease-in; 
} 


/************
* lightSpeedOutLeft *
*************/
@-webkit-keyframes lightSpeedOutLeft { 
    0% { -webkit-transform: translateX(0%) skewX(0deg); opacity: 1; } 
    100% { -webkit-transform: translateX(-100%) skewX(30deg); opacity: 0; } 
} 
@keyframes lightSpeedOutLeft { 
    0% { transform: translateX(0%) skewX(0deg); opacity: 1; } 
    100% { transform: translateX(-100%) skewX(30deg); opacity: 0; } 
} 
.lightSpeedOutLeft.goAway { 
    -webkit-animation-name: lightSpeedOutLeft; 
    animation-name: lightSpeedOutLeft; 
    -webkit-animation-timing-function: ease-in; 
    animation-timing-function: ease-in; 

} 

/************
* rotateOut *
*************/
@-webkit-keyframes rotateOut { 
    0% { 
        -webkit-transform-origin: center center; 
        -webkit-transform: rotate(0); 
        opacity: 1; 
    } 
    100% { 
        -webkit-transform-origin: center center; 
        -webkit-transform: rotate(200deg); 
        opacity: 0; 
    } 
} 
@keyframes rotateOut { 
    0% { 
        transform-origin: center center; 
        transform: rotate(0); 
        opacity: 1; 
    } 
    100% { 
        transform-origin: center center; 
        transform: rotate(200deg); 
        opacity: 0; 
    } 
} 
.rotateOut.goAway { 
    -webkit-animation-name: rotateOut; 
    animation-name: rotateOut; 
}


/************
* rotateOutUpLeft *
*************/
@-webkit-keyframes rotateOutUpLeft { 
    0% { 
        -webkit-transform-origin: left bottom; 
        -webkit-transform: rotate(0); 
        opacity: 1; 
    } 
    100% { 
        -webkit-transform-origin: left bottom; 
        -webkit-transform: rotate(-90deg); 
        opacity: 0; 
    } 
} 
@keyframes rotateOutUpLeft { 
    0% { 
        transform-origin: left bottom; 
        transform: rotate(0); 
        opacity: 1; 
    } 
    100% { 
        -transform-origin: left bottom; 
        -transform: rotate(-90deg); 
        opacity: 0; 
    } 
} 
.rotateOutUpLeft.goAway { 
    -webkit-animation-name: rotateOutUpLeft; 
    animation-name: rotateOutUpLeft; 
}

/************
* rotateOutDownLeft *
*************/

@-webkit-keyframes rotateOutDownLeft { 
    0% { 
        -webkit-transform-origin: left bottom; 
        -webkit-transform: rotate(0); 
        opacity: 1; 
    } 
    100% { 
        -webkit-transform-origin: left bottom; 
        -webkit-transform: rotate(90deg); 
        opacity: 0; 
    } 
} 
@keyframes rotateOutDownLeft { 
    0% { 
        transform-origin: left bottom; 
        transform: rotate(0); 
        opacity: 1; 
    } 
    100% { 
        transform-origin: left bottom; 
        transform: rotate(90deg); 
        opacity: 0; 
    } 
} 
.rotateOutDownLeft.goAway { 
    -webkit-animation-name: rotateOutDownLeft; 
    animation-name: rotateOutDownLeft; 
}
/************
* rotateOutUpRight *
*************/

@-webkit-keyframes rotateOutUpRight { 
    0% { 
        -webkit-transform-origin: right bottom; 
        -webkit-transform: rotate(0); 
        opacity: 1; 
    } 
    100% { 
        -webkit-transform-origin: right bottom; 
        -webkit-transform: rotate(90deg); 
        opacity: 0; 
    } 
} 
@keyframes rotateOutUpRight { 
    0% { 
        transform-origin: right bottom; 
        transform: rotate(0); 
        opacity: 1; 
    } 
    100% { 
        transform-origin: right bottom; 
        transform: rotate(90deg); 
        opacity: 0; 
    } 
} 
.rotateOutUpRight.goAway { 
    -webkit-animation-name: rotateOutUpRight; 
    animation-name: rotateOutUpRight; 
}

/************
* rollOut *
*************/
@-webkit-keyframes rollOut { 
    0% { 
        opacity: 1; 
        -webkit-transform: translateX(0px) rotate(0deg); 
    } 
    100% { 
        opacity: 0; 
        -webkit-transform: translateX(100%) rotate(120deg); 
    } 
} 
@keyframes rollOut { 
    0% { 
        opacity: 1; 
        transform: translateX(0px) rotate(0deg); 
    } 
    100% { 
        opacity: 0; 
        transform: translateX(100%) rotate(120deg); 
    } 
} 
.rollOut.goAway { 
    -webkit-animation-name: rollOut; 
    animation-name: rollOut; 
}
/*****************
* Short Animations
*******************/

/*********************
* fadeInUpShort
*********************/
@-webkit-keyframes fadeInUpShort { 
    0% { 
        opacity: 0; 
        -webkit-transform: translateY(20px); 
    } 
    100% { 
        opacity: 1; 
        -webkit-transform: translateY(0); 
    } 
} 

@keyframes fadeInUpShort { 
    0% { 
        opacity: 0; 
        transform: translateY(20px); 
    } 
    100% { 
        opacity: 1; 
        transform: translateY(0); 
    } 
} 
.fadeInUpShort{
    opacity: 0; 
    -webkit-transform: translateY(20px); 
    transform: translateY(20px); 
}
.fadeInUpShort.go { 
    -webkit-animation-name: fadeInUpShort; 
    animation-name: fadeInUpShort; 
}

/*********************
* fadeInDownShort
*********************/
@-webkit-keyframes fadeInDownShort { 
    0% { 
        opacity: 0; 
        -webkit-transform: translateY(-20px); 
    } 
    100% { 
        opacity: 1; 
        -webkit-transform: translateY(0); 
    } 
} 

@keyframes fadeInDownShort { 
    0% { 
        opacity: 0; 
        transform: translateY(-20px); 
    } 
    100% { 
        opacity: 1; 
        transform: translateY(0); 
    } 
} 
.fadeInDownShort{
    opacity: 0; 
    -webkit-transform: translateY(-20px); 
    transform: translateY(-20px); 
}
.fadeInDownShort.go { 
    -webkit-animation-name: fadeInDownShort; 
    animation-name: fadeInDownShort; 
}

/*********************
* fadeInRightShort 
*********************/
@-webkit-keyframes fadeInRightShort { 
    0% { 
        opacity: 0; 
        -webkit-transform: translateX(20px); 
    } 
    100% { 
        opacity: 1; 
        -webkit-transform: translateX(0); 
    } 
} 
@keyframes fadeInRightShort { 
    0% { 
        opacity: 0; 
        transform: translateX(20px); 
    } 
    100% { 
        opacity: 1; 
        transform: translateX(0); 
    } 
} 
.fadeInRightShort { 
    opacity: 0; 
    -webkit-transform: translateX(20px);  
    transform: translateX(20px); 
}
.fadeInRightShort.go { 
    -webkit-animation-name: fadeInRightShort; 
    animation-name: fadeInRightShort; 
}

/*********************
* fadeInLeftShort 
*********************/
@-webkit-keyframes fadeInLeftShort { 
    0% { 
        opacity: 0; 
        -webkit-transform: translateX(-20px); 
    } 
    100% { 
        opacity: 1; 
        -webkit-transform: translateX(0); 
    } 
} 
@keyframes fadeInLeftShort { 
    0% { 
        opacity: 0; 
        transform: translateX(-20px); 
    } 
    100% { 
        opacity: 1; 
        transform: translateX(0); 
    } 
} 
.fadeInLeftShort { 
    opacity: 0; 
    -webkit-transform: translateX(-20px);  
    transform: translateX(-20px); 
}
.fadeInLeftShort.go { 
    -webkit-animation-name: fadeInLeftShort; 
    animation-name: fadeInLeftShort; 
}

	</style>



 		<style>
		  @font-face {
			font-family: 'Konexy';
			src: url('{{ 'KonexyBoldExpanded.woff2' | asset_url }}') format('woff2'),
				url('{{ 'KonexyBoldExpanded.woff' | asset_url }}') format('woff');
					font-weight: bold;
				font-style: normal;
				font-display: swap;
		}
		.promoted-products-box {
    display: none !important;
}
           .innercol {
    min-height: 156px;
          }
		  .innercol {
 			margin-top: 40px;
			}
         .brosstop {
			margin-top: 42px;
		}
          .sec2{margin-top:0px;}
		  	@charset "utf-8";
	/* CSS Document */

	/*font-family: 'Source Code Pro', monospace;*/
	html {
	  scroll-behavior: smooth;
	} 
@font-face {
    font-family: 'Konexy Bold Expanded';
    src: url('{{ 'KonexyBoldExpanded.woff2' | asset_url }}') format('woff2'),
        url('{{ 'KonexyBoldExpanded.woff' | asset_url }}') format('woff');
          	font-weight: bold;
		font-style: normal;
		font-display: swap;
}

	

	@font-face {
		font-family: 'Konexy Bold Expanded Outline';
		src: url('../fonts/KonexyBoldExpandedOutline.eot');
		src: local('Konexy Bold Expanded !important Outline'), local('KonexyBoldExpandedOutline'),
			url('../fonts/KonexyBoldExpandedOutline.eot?#iefix') format('embedded-opentype'),
			url('../fonts/KonexyBoldExpandedOutline.woff2') format('woff2'),
			url('../fonts/KonexyBoldExpandedOutline.woff') format('woff'),
			url('../fonts/KonexyBoldExpandedOutline.ttf') format('truetype'),
			url('../fonts/KonexyBoldExpandedOutline.svg#KonexyBoldExpandedOutline') format('svg');
		font-weight: bold;
		font-style: normal;
		font-display: swap;
	}

	@font-face {
		font-family: 'Konexy Expanded';
		src: url('../fonts/KonexyExpanded.eot');
		src: local('Konexy Expanded'), local('KonexyExpanded'),
			url('../fonts/KonexyExpanded.eot?#iefix') format('embedded-opentype'),
			url('../fonts/KonexyExpanded.woff2') format('woff2'),
			url('../fonts/KonexyExpanded.woff') format('woff'),
			url('../fonts/KonexyExpanded.ttf') format('truetype'),
			url('../fonts/KonexyExpanded.svg#KonexyExpanded') format('svg');
		font-weight: normal;
		font-style: normal;
		font-display: swap;
	}

	@font-face {
		font-family: 'Konexy Expanded Outline';
		src: url('../fonts/KonexyExpandedOutline.eot');
		src: local('Konexy Expanded Outline'), local('KonexyExpandedOutline'),
			url('../fonts/KonexyExpandedOutline.eot?#iefix') format('embedded-opentype'),
			url('../fonts/KonexyExpandedOutline.woff2') format('woff2'),
			url('../fonts/KonexyExpandedOutline.woff') format('woff'),
			url('../fonts/KonexyExpandedOutline.ttf') format('truetype'),
			url('../fonts/KonexyExpandedOutline.svg#KonexyExpandedOutline') format('svg');
		font-weight: normal;
		font-style: normal;
		font-display: swap;
	}

	@font-face {
		font-family: 'Lato', sans-serif !important;
		src: url('../fonts/GTAmerica-Bd.eot');
		src: local('GT America Bd'), local('GTAmerica-Bd'),
			url('../fonts/GTAmerica-Bd.eot?#iefix') format('embedded-opentype'),
			url('../fonts/GTAmerica-Bd.woff2') format('woff2'),
			url('../fonts/GTAmerica-Bd.woff') format('woff'),
			url('../fonts/GTAmerica-Bd.ttf') format('truetype'),
			url('../fonts/GTAmerica-Bd.svg#GTAmerica-Bd') format('svg');
		font-weight: bold;
		font-style: normal;
		font-display: swap;
	}

	@font-face {
		font-family: 'Lato', sans-serif !important;
		src: url('../fonts/GTAmerica-Rg.eot');
		src: local('Lato'), local('GTAmerica-Rg'),
			url('../fonts/GTAmerica-Rg.eot?#iefix') format('embedded-opentype'),
			url('../fonts/GTAmerica-Rg.woff2') format('woff2'),
			url('../fonts/GTAmerica-Rg.woff') format('woff'),
			url('../fonts/GTAmerica-Rg.ttf') format('truetype'),
			url('../fonts/GTAmerica-Rg.svg#GTAmerica-Rg') format('svg');
		font-weight: normal;
		font-style: normal;
		font-display: swap;
	}

	@font-face {
		font-family: 'Lato', sans-serif !important;
		src: url('../fonts/GTAmerica-Md.eot');
		src: local('Lato'), local('GTAmerica-Md'),
			url('../fonts/GTAmerica-Md.eot?#iefix') format('embedded-opentype'),
			url('../fonts/GTAmerica-Md.woff2') format('woff2'),
			url('../fonts/GTAmerica-Md.woff') format('woff'),
			url('../fonts/GTAmerica-Md.ttf') format('truetype'),
			url('../fonts/GTAmerica-Md.svg#GTAmerica-Md') format('svg');
		font-weight: 500;
		font-style: normal;
		font-display: swap;
	}

	body{}

	h1, h2, h3, h4, h5, h6, p, ul{
		margin: 0;
	}
p {
        font-family: 'Lato', sans-serif !important;
    font-size: 20px;
    line-height: 28px;
	margin-bottom: 1rem;
}
a {outline : none !important;}
a img{outline : none !important;}
li {
        font-family: 'Lato', sans-serif !important;
     font-size: 20px;
    line-height: 28px;
	margin-bottom: 1rem;
}
.boxes p{font-size: 18px;
line-height: 26px;}
.boxes1 p{font-size: 18px;
line-height: 26px;}
	a, a:hover, a:focus{
		text-decoration: none;
	}
	ol li{
		list-style-type:decimal;
		font-size: .8rem;
		line-height: 1rem;
		margin: 1rem;
	}
select:focus-visible {
    border: none !important;
    outline: none;
}
.btn:focus {
    box-shadow: none !important;
}
	main { overflow-x: hidden }

	/** Common Styles **/
	.cta_btn{
		background: #FF3614;
		border: 1px solid #FF3614;
		border-radius: 30px;
		color: #fff;
		font-size: 20px;
		font-family: 'Konexy' !important;
		font-weight: bold;
		padding: 0.5rem 2.5rem;
		transition: all 0.3s linear;
		-webkit-transition: all 0.3s linear;
		-moz-transition: all 0.3s linear;
		-ms-transition: all 0.3s linear;
		-o-transition: all 0.3s linear;
	}
	.cta_btn:hover, .cta_btn:focus{
		background: #D92708;
		border-color: #D92708;
		text-decoration: none;
	}
	.nav-btn:hover { text-decoration: none; }
	.grnt_txt{
		color: #fff;
		font-size: 0.75rem;
		font-family: 'Source Code Pro', monospace;
		font-weight: 500;
	}

	.sticky{
		position: fixed;
		width: 100%;
		top: 0;
		left: 0;
		z-index: 9999;
		background: #222222 !important;
		padding: 1rem 1.5rem 1.125rem !important;
	}
button .fa {
    font-size: 23px;
}

	/** Offer Banner Styles **/
	.offer_bnr{
		max-width: 100%;
		background: #fff;
		padding: 0.875rem 0;
	}
.blackbg img {
    width: 100%;
}
	.offer_bnr p{
		color: #222222;
		font-size: 0.875rem;
		line-height: 1.125rem;
		font-family: 'Konexy' !important;
	}
	.offer_bnr p span.red_txt{
		color: #FF3600;
	}
.steps {
    width: 90%;
    margin: 0 auto;
}
.rc_popup {
    display: none !important;
}
.btntry img {
    width: 40%;
    margin-top: 6px;
}
.sec2 .sec2_rgt {
    position: relative;
    margin-top: 27%;
}
#benefits {
    position: relative;
}
.sec2_canvas_block img {
    position: fixed;
}
.btntry {
    text-align: center;
}
	/** Hero Section Styles **/
	.hero{
		position: relative;
		max-width: 100%;
		background: #222222;
		background-image: url('https://cdn.shopify.com/s/files/1/0013/0731/2174/files/herobanner.png?v=1632920656');
		background-size: cover;
		background-repeat: no-repeat;
		padding:0px 0 10px;
	}
	.hero nav .nav_btn{}
	.navbar-nav .nav-link{
		color: #fff !important;
		font-size: 0.875rem;
		font-weight: bold;
		padding-right: 0 !important;
		padding-left: 0 !important;
		box-sizing: border-box;
		-webkit-box-sizing: border-box;
		line-height: 2.125rem;
		font-family: 'Lato', sans-serif !important;
	}
	.navbar-nav .nav-item{
		margin-right: 1rem;
		margin-left: 1rem;
	}
	.navbar-nav .nav-link:hover, .navbar-nav .nav-link:focus{
		border-bottom: 2px solid #FF3614;
	}
	.active{
		border-bottom: 2px solid #FF3614;
	}
	.navbar{
		padding: 1rem 1rem 4rem;
		background: transparent;
		position: fixed;
		left: 0;
		right: 0;
		z-index: 99;
	}
.product-single__meta {
    margin-top: 60px;
}
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
.rc_select {
    padding: 5px 20px 0 !important;
    border-radius: 10px;
    width: 100%;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield !important;
}
.product-single__title {
    margin-bottom: .5rem;
    font-size: 40px;
    font-family: Konexy !important;
}
#SingleOptionSelector-0 {
    background: #191919;
    color: #fff;
    border: #ffdead;
    width: 57%;
}
.selector-wrapper.js.product-form__item {
    display: flex;
    align-items: center;
    background: #191919;
    color: #d5d5d5;
    font-size: 1.1rem;
    position: relative;
    font-weight: 900;
    text-transform: uppercase;
    justify-content: center;
    margin-bottom: 10px;
    user-select: none;
}
.selector-wrapper.js.product-form__item::before {
content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 0;
    height: 0;
    border-top: 2rem solid transparent;
    border-bottom: 2rem solid transparent;
    border-left: 1rem solid #fff;
}
.selector-wrapper.js.product-form__item::after {
    content: "";
    position: absolute;
    right: 0;
    top: 0;
    width: 0;
    height: 0;
    border-top: 2rem solid transparent;
    border-bottom: 2rem solid transparent;
    border-right: 1rem solid #fff;
}
.thumbnails-wrapper .grid__item {
 
    padding-left: 0;
  ;
}
.grid__item.product-single__photos.medium-up--one-half {
    
    margin-right: 0 !important;
}
.grid__item.product-single__photos.medium-up--one-half {
    box-shadow: none;
  
}
img.product-single__thumbnail-image {
    border: none !important;
}
.row1 .col-md-7 {
    padding: 0;
}
.money {
    font-size: 28px;
    font-family: Konexy !important;
}
.row1 .col-md-5 {
    padding: 0;
}
input[type="number"] {
  -moz-appearance: textfield;
  -webkit-appearance: none;
}
input[type="button"] {
  -webkit-appearance: button;
  cursor: pointer;
}
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
}
.input-group .button-minus,	
.input-group .button-plus {
  font-weight: bold;
  height: 38px;
  padding: 0;
  width: 38px;
  position: relative;
}

.input-group .quantity-field {
    position: relative;
    height: 38px;
    left: -6px;
    text-align: center;
    width: 48px;
    display: inline-block;
    font-size: 13px;
    margin: 0 0 5px;
        margin-right: 0px;
        margin-left: 0px;
    resize: vertical;
    background: #ff5209;
    border: none;
    margin-left: 11px;
    margin-right: 12px;
    color: #fff;
    font-size: 20px;

}
.row1 {
    width: 100%;
}
.button-plus {
  left: -13px;
}
.input-group input[type="button"] {
    background-color: #ff5209;
    min-width: 32px;
    width: auto;
    transition: all .3s ease;
    color: #fff;
    font-size: 30px;
    border: none;
}
div.rc_block__type {
    padding: 0 !important;
}
	.hero .pre_text{
		color: #fff;
		padding: 10px;
		font-family: 'Lato', sans-serif !important;
	}
	.hero .hero_txt .hero_hd{
	color: #fff;
		font-size: 27px;
		line-height: 38px;
		font-family: 'Konexy' !important;
		padding-right: 3rem;
	}
	
	.hero .hero_txt .prod_overview li {
    float: left;
    width: 100%;
    margin-bottom: 0;
    line-height: 0;
	margin-top: -28px;
}
#benefits .sec4_btn {
    width: 19%;
    text-align: center;
    margin-top: 29px;
}
.sec2_lt {
    color: #fff;
}
	.hero .hero_txt .prod_overview li img {
    float: left;
    width: 9%;
    position: relative;
    top: 57px;
    left: -6%;
}
	.hero .hero_txt .prod_overview li span {
    color: #fff;
    font-size: 20px;
    line-height: 27px;
    font-weight: 500;
     font-family: 'Lato', sans-serif !important;
    margin-left: 2.5rem;
    float: left;
}
.hero .hero_txt .hero_btn:hover {
    background: #E46B58;
    color: #fff;
}
	.hero .hero_txt .hero_btn {
    padding: 0.65rem 2.5rem;
    margin-top: 2.5rem;
	float:left;
}
	.hero .hero_txt .grnt_txt{
		margin-top: 1.5rem;
		margin-left: 1.625rem;
	}
	.row.testimonials {
		margin-top: 40px;
	}
	.bestsller .price-box {
    padding-bottom: 56px;
}
	.sec1_down_rgt {
		margin-top: 30px;
	}
	.hero video{
		width: 100%;
		height: 100%;
	}
	.boxes {
    box-shadow: 1px 0 9px 3px #ddd;
    min-height:397px;
    padding: 33px 10px 15px 10px;
}
	.hero .video{
		width: 100%;
		height: 100%;
	}
	.hero .hero_cont{

		padding-top: 40px;
	}
	
	.boxes img {
		margin-bottom: 13px;
	}
.boxes1 {
    box-shadow: 1px 0 9px 3px #ddd;
    min-height:235px;
    padding: 33px 10px 15px 10px;
}
	.hero .video{
		width: 100%;
		height: 100%;
	}
	.hero .hero_cont{

		padding-top: 40px;
	}
	
	.boxes1 img {
		margin-bottom: 13px;
	}
	.bnrimage {
		width: 100%;
		margin: 0 auto;
	}
	.hero_cont_box ul {
		margin-left: 37px;
	}
	.hero .fadeInDownShort{
		opacity: 1;
		-webkit-transform: none;
		transform: none;
	}
	.textcentre {
		text-align: center;
		margin-bottom: 40px;
	}
	p.hero_hdsecond {
		    font-size: 25px;
    color: #fff;
    font-family: Lato,sans-serif !important;
    line-height: 33px;
}
	}
	
	.list-unstyled li {
    font-family: Lato !important;
}
	/** Section One Styles **/
	.sec1{
		    max-width: 100%;
    background: #fff;
    padding-bottom: 52px;
	}
	p.toprght {
    background: #FF5209;
    padding: 15px 20px 15px 38px;
    box-shadow: 0 4px 4px 0 #000;
    border-radius: 2px;
    font-size: 20px;
}
.bros p {
    font-size: 20px;
    margin-top: 19px;
}
.bros {
    width: 70%;
}
.bross a {
   width: 59%;
float: left;
text-align: center;
}
.sec2_cont p {
    color: #fff;
}
.why {
    padding: 60px 0 0;
}
	.why .txt1{
		color: #222222;
		font-size: 33px;
line-height: 44px;
		font-family: 'Konexy' !important;
	}
	.sec30 .txt1{
		color: #222222;
		font-size: 24px;
line-height: 36px;
		font-family: 'Konexy' !important;
	}
	.blackbgsec .txt1{
		color: #222222;
		font-size: 24px;
line-height: 36px;
		font-family: 'Konexy' !important;
	}
	.txt1{font-family: 'Konexy' !important;}
	.steps {
    padding-top: 60px;
}
	.blackbg {
    background: #222;
    color: #fff !important;
    padding-top: 80px;
    padding-bottom: 80px;
}
.blackbg .txt1 {
    color: #fff;
}
.blackbg p {
    color: #fff !important;
}

.prework {
    padding: 80px 0 40px;
}

.text3 {
    font-family: 'Konexy' !important;
    font-size: 33px;
    text-align: center;
}
.textpro {
    text-align: center;
    font-size: 20px;
    font-family: 'Lato', sans-serif !important;
}
.prorow li {
    list-style: initial;
    font-size: 20px;
    margin-bottom: 15px;
    font-family: 'Lato', sans-serif !important;
}
.prorow ul {
    margin-top: 40px;
}
.prorow {
    padding: 40px 0;
}
	.sec1 .txt2 {
    color: #222222;
    font-size: 20px;
    line-height: 26px;
    margin-top: 2rem;
    font-family: 'Lato', sans-serif !important;
}
	.sec1 .txt3{
		color: #222222;
		line-height: 2.125rem;
		font-size: 1.4375rem;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
	}
	.sec1 .sec1_up .sec1_up_lt video{
		width: 100%;
		height: 100%;
		position: relative;
		margin-top: -3rem;
	}
	.sec1 .sec1_video{
		margin-top: -2rem;
	}
	.sec1 .sec1_up .sec1_up_rgt .txt1{
		margin-top: 3rem;
	}
	.sec1 .sec1_up .sec1_up_rgt .txt2{
		margin-top: 1rem;
	}
	.sec1 .sec1_down .sec1_down_lt .txt3{
		margin-top: 3rem;
	}
	.sec1 .sec1_down .sec1_down_lt .txt2{
		margin-top: 2rem;
	}
	.sec1 .sec1_down .sec1_down_lt .txt1{
		margin-top: 5rem;
	}
	.sec1 .sec1_down .sec1_down_lt{
		width: 84%;
		margin-left: 7rem;
	}
	.sec1 .sec1_down{
		position: relative;
	}
	.sec1 .sec1_down .sec1_down_rgt img{
		position: relative;
		right: 0;
		width: 90%;
		bottom: -9rem;
	}
	.sec1 .sec1_down_box{
		max-width: 1920px;
		width: 100%;
		margin: 0 auto;
			
	}
	p.headngintro {
   font-size: 120px;
font-family: 'Konexy' !important;
text-align: center;
margin-top: 60px;
color:#fff;
}
p.meet {
    font-family: 'Konexy' !important;
    font-size: 30px;
}
section.bgs p {
    color: #000;
    margin-top: 7px;
}
.promoted-products-box {
    display: none !important;
}
.bigtext {
    color: #fff;
    text-align: center;
    font-size: 25px;
    font-family: 'Konexy' !important;
    margin-top: 51px;
}.bigtextleft {
    color: #fff;
    text-align: left;
    font-size: 25px;
    font-family: 'Konexy' !important;
    margin-top: 51px;
}
.testup {
    font-weight: bold;
}
.innercol {
    background: #fff;
    min-height: 156px;
    padding: 12px 20px 12px 20px;
    border-radius: 3px;
	margin-top:-45px;
}
.bgs{background:url('https://cdn.shopify.com/s/files/1/0013/0731/2174/files/meet-the-team-ng.png?v=1632920656');    
padding: 87px 0 80px 0;
    background-size: cover;
    background-repeat: no-repeat;
}
.innercol p {
    color: #000 !important;
    margin-top: 15px;
}
.togather {
    text-align: center;
    margin-top: 51px;
    margin-bottom: 40px;
	color:#fff;
}
	/** Section Two Styles **/
	.sec2{
		max-width: 100%;
    background: #222222;
    padding-bottom: 8rem;
    padding-top: 6rem;
    margin-top: -42px;
	color: #fff;
	}
	.sec2_lt .sec2_btn {
    display: inline-block;
}
	.prorow {
    width: 90%;
    margin: 0 auto;
}
	.sec2 .txt1{
		font-size: 1.625rem;
		line-height: 2.125rem;
		font-weight: 500;
		font-family: 'Lato', sans-serif !important;
		color: #fff;
	}
	.sec2 .logo_img{
		margin-top: 2.5rem;
	}
	.sec2 .sec_hd_mob{
		color: #fff;
		font-size: 1.875rem;
		line-height: 2rem;
		font-family: 'Konexy' !important;
	}
	.sec2 .sec2_cont{
		margin-top: 8rem;
	}
	.sec2 .sec2_lt .sec2_hd{
		color: #fff;
		font-size: 3rem;
		line-height: 2.75rem;
		font-family: 'Konexy' !important;
	}

	.sec2 .sec2_lt .sec2_txt{
		color: #A7BEC3;
		font-size: 1.1125rem;
		line-height: 1.25rem;
		margin-top: 1.5rem;
		font-family: 'Lato', sans-serif !important;
	}
	.sec2 .sec2_lt .burn .title, .sec2 .sec2_lt .build .title{
		width: 100%;
		border-top: 1px solid #9CB6BB;
		border-bottom: 1px solid #9CB6BB;
		padding: 0.5rem 0;
	}
	.sec2 .sec2_lt .burn .title p, .sec2 .sec2_lt .build .title p{
		color: #fff;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
		line-height: 2.125rem;
		font-size: 1.0625rem;
		letter-spacing: 2px;
	}
	.sec2 .sec2_lt .burn .title+p, .sec2 .sec2_lt .build .title+p{
		color: #fff;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
		font-size: 1.375rem;
		line-height: 2.125rem;
		letter-spacing: 2px;
		margin-top: 2rem;
	}
	.sec2 .sec2_lt .burn .title img, .sec2 .sec2_lt .build .title img{
		height: 34px;
	}
	.sec2 .sec2_lt .burn .content p, .sec2 .sec2_lt .build .content p{
		color: #fff;
    font-size: 20px;
    line-height: 25px;
    margin-top: 1.5rem;
    font-family: 'Lato', sans-serif !important;
	}
	.testup {
    font-weight: bold;
}
	.sec2 .sec2_lt .burn{
		margin-top: 4rem;
	}
	.secblack p {
    color: #fff;
}
	.sec2 .sec2_lt .build{
		margin-top: 4rem;
	}
	.sec2 .sec2_lt .sec2_btn{
		padding: 1rem 5.5rem;
		margin-top: 3rem;
	}
	.sec2 .sec2_lt .grnt_txt{
		font-size: 0.875rem;
		line-height: 2.125rem;
		margin-top: 1rem;
		margin-left: 0.5rem;
	}
	.sec2 .sec2_rgt{
		position: relative;
	}
	.sec2 .sec2_rgt .prod_img{
		width: 90%;
		margin-top: 4rem;
	}
	.sec2 .sec2_rgt .burn_build{
		width: 24%;
	}
	.sec2 .callout{
		margin: 2rem;
	}
	.sec2 .callout .callout_head{
		background: #ff36148a;
		color: white;
		padding: .5rem;
		font-family: 'Lato', sans-serif !important;
		font-weight: bold;
	}
	.sec2 .callout .callout_body{
		border: 1px solid #ff36148a;
		padding: 0 .5rem 1rem;
	}

	/** Gradient Section Styles **/
	.grad_sec{
		max-width: 100%;
		position: relative;
		height: 854px;
		padding-bottom: 50px;
		padding-top: 50px;
		overflow: hidden;
	}
	.grad_sec video{
		/*width: 100%;
		height: 100%;*/
		min-width: 100%;
		position: fixed;
		top: 0;
		z-index: -999;
	}
	.grad_sec .lazy {
		/*width: 100%;
		height: 100%;*/
		min-width: 100%;
		position: fixed!important;
		top: 0;
		z-index: -999;
	}

	.grad_sec .grad_sec_txt{
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0;
		left: 0;
	}
	.grad_sec .grad_sec_txt .container, .grad_sec .grad_sec_txt .row{
		height: 100%;
	}
	.grad_sec .grad_sec_txt p{
		color: #fff;
		font-size: 1.5rem;
		line-height: 2rem;
		letter-spacing: 2px;
		font-family: 'Konexy' !important;
	}
	.grad_sec .watermark{
		position: absolute;
	}
	.grad_sec .watermark_left{
		left: 0;
		bottom: 0.325rem;
	}
	.grad_sec .watermark_right{
		top: 0;
		right: 0;
	}
	.grad_sec .watermark p{
		font-size: 8.5rem;
		line-height: 6.5rem;
		letter-spacing: 10px;
		font-family: 'Konexy Bold Expanded !important Outline';
		color: rgba(255, 255, 255, 0.2);
	}
	.grad_sec .watermark p.txt1{
		margin-left: -12px;
	}

	/** Section Three Styles **/
	.sec3{
		max-width: 100%;
		background: #fff;
		padding: 3rem 0 4rem;
	}
	.sec3 .txt1{
		color: #222222;
		font-size: 33px;
line-height: 44px;
		font-family: 'Konexy' !important;
	}
	.sec3 .txt2{
		color: #222222;
		font-size: 1.125rem;
		line-height: 2.125rem;
		margin-top: 3rem;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
	}
	.sec30 {
    max-width: 100%;
    background: #f5f5f5;
    padding: 6rem 0 4rem;
}	
.secblack {
    max-width: 100%;
    background: #222;
	color:#fff;
    padding: 4rem 0 4rem;
}
.secblack .txt2 {
    color: #fff !important;
}
.secblack .txt1 {
    color: #fff !important;
}
.secgray {
    max-width: 100%;
    background: #f5f5f5;
    padding: 6rem 0 4rem;
}
.secblack img {
    margin-bottom: 30px;
}
.secgray img {
    margin-bottom: 30px;
}
.eight {
    background: #fff;
    text-align: center;
	padding: 6rem 0 4rem;
}

.blackbgsec {
    max-width: 100%;
    background: #fff;
    padding: 6rem 0 4rem;
}
.brosstop {
    font-weight: 600;
}
.bross li {
    list-style: disc;
}
/**********table**********/
.fistbottle {
    margin-top: 25px;
}
.free-shop {
    margin-top: 14px;
}
.price-box {
    background: linear-gradient(90.64deg, rgba(244, 244, 244, 0.99) 0.3%, rgba(223, 223, 223, 0.82) 53.3%, #E8E8E8 103.09%);
    border: 1px solid #E0E0E0;
    box-sizing: border-box;
    padding-bottom: 30px;
}
.tb-name {
    background-color: #000;
    padding: 13px 0px;
    text-align: center;
    color: #fff;
}
.boder-img {
    position: relative;
}
.centered {
    position: absolute;
    top: 33%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    width: 100%;
}
.centered p {
    margin-bottom: 6px;
    color: #fff;
    font-size: 22px;
}
.centered h3 {
    margin-top: 0;
    color: #fff;
    font-size: 22px;
    font-weight: 600;
}
.bottle-img {
    text-align: center;
    position: relative;
    margin-top: 6px;
}
.bottle-img img {
    width: 100%;
}
.top-left {
    position: absolute;
    top: -20px;
    right: 37px;
}
.top-left img {
    width: 80%;
}
.price-cut {
    margin-bottom: 15px;
}
.price-cut h4 {
    color: #929292;
    text-align: center;
    font-weight: 600;
    font-size: 20px;
    margin-bottom: 0;
}
.cut-line {
    position: absolute;
    top: 19%;
    left: 20%;
    border: 2px solid #E6118E;
    width: 61%;
    transform: rotate(-4deg);
    text-align: center;
}
.price-cut h3 {
    color: #E6118E;
    text-align: center;
    font-weight: 600;
    font-size: 24px;
    margin-top: 10px;
}
.price-each {
    background: #FF5209;
    padding: 12px 0px;
}
.price-each h3 {
    text-align: center;
    color: #fff;
    font-weight: 600;
    margin: 0;
}
.left-free {
    width: 50%;
    float: left;
    text-align: center;
}
.free-text {
    width: 75%;
    margin: 0 auto;
        margin-top: 0px;
    margin-top: 11px;
}
.bottle-img {
    padding: 16px 0 20px 5px;
}
.free-text p {
    font-weight: 600;
    font-size: 12px;
    line-height: 14px;
}
.price-cut {
    position: relative;
}
.right-day {
    width: 50%;
    float: left;
    text-align: center;
}
.right-day {
    text-align: center;
}
p.text1 {
    font-family: 'Konexy' !important;
    font-size: 33px;
    line-height: 44px;
}	
p.text2 {
    font-family: 'Konexy' !important;
    font-size: 33px;
    line-height: 44px;
}	
.free-text {
    width: 75%;
    margin: 0 auto;
        margin-top: 0px;
    margin-top: 11px;
}
#MainContent {
    padding-top: 0 !important;
}
.free-text p {
    font-weight: 600;
}
#AddToCart-product-nitro{
    background: #ff5209;
}
#AddToCart-product-nitro span {
    color: #fff;
}
.rc_label.rc_label__onetime {
    font-size: 13px;
}
.rc_label.rc_label__autodeliver {
    font-size: 13px;
}
.rc_label.rc_label__deliver_every {
    padding: 0;
}
div.rc_block__type--active {
    background-color: #f2f2f200 !important;
}
#cartsection {
   width: 100%;
margin: 21px auto;
background: linear-gradient(90.64deg,rgba(244,244,244,.99) .3%,rgba(223,223,223,.82) 53.3%,#e8e8e8 103.09%);
padding: 20px 17px;
}
#rc_shipping_interval_frequency {
    border-radius: 20px;
    height: 44px;
    background-color: #fff;
    padding: 0 25px;
    color: #4f5362;
    font-size: 16px;
    border: 2px solid #ddd;
    box-shadow: none;
    width: 73%;
}
.selector-wrapper.js.product-form__item label {
    font-size: 18px;
}
.add-btns {
    text-align: center;
    margin: 18px 0px 30px;
}
.add-btns button {
    background-color: #FF5209;
    color: #fff;
    padding: 9px 32px;
    border-radius: 3px;
    font-size: 21px;
    font-weight: 600;
    text-decoration: none;
  border: none;
}
.add-btns button span {
    margin-right: 10px;
}
.card-icons {
    text-align: center;
}
.card-icons img {
    width: 75%;
}





	.sec3 img.sec3_img{
		margin-top: 4rem;
	}
	/*#pouch { margin-top: 11px; }*/
	/** Section Four Styles **/
	.sec4{
		max-width: 100%;
		background: #222222;
		padding: 6rem 0 10rem;
	}
	.sec4 .sec_hd{
		color: #fff;
		font-size: 3.5rem;
		line-height: 3.75rem;
		font-family: 'Konexy' !important;
	}
	.sec4 .sec4_subhd{
		color: #A7BEC3;
		line-height: 2.5rem;
		font-size: 1.4375rem;
		margin-top: 2rem;
		margin-bottom: 3rem;
		font-family: 'Lato', sans-serif !important;
	}
	.sec4 .works_box .txt1{
		color: #fff;
		font-size: 1.5rem;
		line-height: 2.5rem;
		padding-top: 1rem;
		font-family: 'Konexy' !important;
	}
	.sec4 .works_box .txt1 img{
		border-radius: 50%;
	}
	.sec4 .works_box .txt2{
		color: #fff;
		font-size: 1rem;
		line-height: 2rem;
		margin-top: 0.75rem;
		font-family: 'Lato', sans-serif !important;
	}
	.sec4 .works_box .works_box_cont{
		/*border-top: 1px solid #9CB6BB;*/
		position: relative;
	}
	.sec4 .works_box .works_box_cont:before{
		content: "";
		position: absolute;
		top: 0;
		left: 0;
		width: 120%;
		height: 1px;
		background: #9CB6BB;
		z-index: 1;
	}
	.sec4 .works_box3 .works_box_cont:before, .sec4 .works_box4 .works_box_cont:before{
		left: initial;
		right: 0;
		width: 130%;
	}
	.sec4 .works_box1, .sec4 .works_box3{
		margin-bottom: 4rem;
	}
	.sec4 .works_box1{
		margin-top: 7.25rem;
	}
	.sec4 .works_box3{
		margin-top: 16.5rem;
	}
	.sec4 .sec4_mid .sec4_prod{
		position: relative;
		z-index: 2;
	}
	.sec4 .sec4_btn{
		padding: 1rem 5.5rem;
		margin-top: 7rem;
	}
	.sec4 .grnt_txt{
		font-size: 0.875rem;
		line-height: 2.125rem;
		margin-top: 1rem;
	}

	/** Section Five Styles **/
	.sec5{
		max-width: 100%;
		background: #fff;
		position: relative;
		padding-bottom: 10rem;
	}
	.sec5:before{
		content: "";
		position: absolute;
		width: 100%;
		height: 360px;
		background: #222222;
		top: 0;
		left: 0;
	}
	.sec5 .sec5_cont .sec5_hd{
		color: #fff;
		font-size: 3rem;
		line-height: 2.75rem;
		margin-top: 1.5rem;
		font-family: 'Konexy' !important;
		padding-right: 3rem;
	}
	.sec5 .sec5_mob_hd{
		color: #fff;
		font-size: 3.125rem;
		line-height: 2.75rem;
		font-family: 'Konexy' !important;
		padding-top: 1.5rem;
		position: relative;
	}
	.sec5 .sec5_cont .step_sec .step_box .step_num{
		color: #222222;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
		font-size: 1rem;
		line-height: 2.125rem;
	}
	.sec5 .sec5_cont .step_sec .step_box .step_name{
		color: #222222;
		font-size: 1.75rem;
		line-height: 2rem;
		margin-top: 0.5rem;
		font-family: 'Konexy' !important;
	}
	.sec5 .sec5_cont .step_sec .step_box .step_txt{
		color: #222222;
		font-size: 1rem;
		line-height: 2rem;
		margin-top: 2rem;
		font-family: 'Lato', sans-serif !important;
	}
	.sec5 .sec5_cont .step_sec .step_box{
		margin-bottom: 6rem;
		position: relative;
		width: 58%;
		margin-left: 6rem;
	}
	.sec5 .sec5_cont .step_sec .step_box:before{
		content: "";
		position: absolute;
		width: 70px;
		height: 1px;
		background: #9CB6BB;
		top: 17px;
		left: -96px;
	}
	.sec5 .sec5_cont .step_sec{
		margin-top: 5.75rem;
		border-left: 1px solid #9CB6BB;
		padding: 7rem 0 3rem;
	}
	.sec5 .sec5_img img{
		width: 90%;
	}
	.sec5 ul{
		margin-top: 6rem;
	}
	.sec5 ul li:first-child:after{
		content:"**";
		color: #333;
		float: left;
	}
	.sec5 ul li{
		margin: 0 1rem;
	}
	.sec5 ul li p{
		color: #1F1F1F;
		font-size: 0.875rem;
		font-weight: 500;
		line-height: 1.125rem;
		letter-spacing: 2px;
		font-family: 'Lato', sans-serif !important;
		margin-top: 1.25rem;
	}
	.sec5 .sec5_btn{
		padding: 1rem 5.5rem;
		margin-top: 5rem;
	}
	.sec5 .grnt_txt{
		font-size: 0.875rem;
		line-height: 2.125rem;
		margin-top: 1rem;
		color: #222222;
	}

	/** Section Six Styles **/
	.sec6{
		max-width: 100%;
		background: #222222;
		padding-bottom: 8rem;
	}
	.sec6_top .sec6_top_lt video{
		width: 100%;
		height: 100%;
		position: relative;
		margin-top: -4rem;
	}
	.sec6 .sec6_video{
		margin-top: -4rem;
	}
	.sec6 .sec6_top .sec6_top_rgt .review_slider{
		width: 90%;
		margin-left: auto;
		margin-top: 5.5rem;
	}
	.sec6_top .sec6_top_rgt .review_slider .slide .rvw_txt{
		color: #fff;
		font-size: 1.05rem;
		line-height: 1.5rem;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
	}
	.sec6_top .sec6_top_rgt .review_slider .slide .author{
		color: #fff;
		font-size: 1.125rem;
		line-height: 2.5rem;
		position: relative;
		padding-left: 90px;
		margin-top: 1rem;
		font-family: 'Konexy' !important;
	}
	.sec6_top .sec6_top_rgt .review_slider .slide .author:before{
		content: "";
		position: absolute;
		width: 80px;
		height: 1px;
		background: #9CB6BB;
		top: 50%;
		left: 0;
	}
	.sec6 .sec6_btm .sec6_btm_lt{
		width: 78%;
		margin-left: 12rem;
		position: relative;
	}
	.sec6 .sec6_btm .sec6_btm_lt .txt1{
		color: #fff;
		font-size: 2.875rem;
		line-height: 2.625rem;
		margin-top: 1.5rem;
		font-family: 'Konexy' !important;
	}
	.sec6 .sec6_btm .sec6_btm_lt .txt2{
		color: #A7BEC3;
		font-size: 1.225rem;
		line-height: 1.75rem;
		margin-top: 2rem;
		font-family: 'Lato', sans-serif !important;
	}
	.sec6 .sec6_btm .sec6_btm_lt ul li:first-child:after{
		content:"**";
		float:left;
		color: #fff;
	}
	.sec6 .sec6_btm .sec6_btm_lt ul li p{
		color: #fff;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
		font-size: 0.75rem;
		line-height: 1.125rem;
		margin-top: 1rem;
	}
	.sec6 .sec6_btm .sec6_btm_lt ul{
		margin-top: 3rem;
	}
	.sec6 .sec6_btm .sec6_btm_lt ul li{
		margin: 0 0.875rem;
	}
	.sec6 .sec6_btm .sec6_btm_lt ul li:first-child{
		margin-left: 0;
	}
	.sec6 .sec6_btm .sec6_btm_lt .sec6_btn{
		padding: 1rem 5.5rem;
		margin-top: 5rem;
	}
	.sec6 .sec6_btm .sec6_btm_lt .grnt_txt{
		font-size: 0.875rem;
		line-height: 2.125rem;
		margin-top: 1rem;
		margin-left: 0.5rem;
	}
	.sec6 .sec6_btm .sec6_btm_rgt img{
		width: 70%;
		position: relative;
		right: 0;
	}
	.sec6 .sec6_btm{
		margin-top: 8rem;
	}
	.sec6 .sec6_btm_box{
		max-width: 1920px;
		width: 100%;
		margin: 0 auto;
	}

	/** Package Section Styles **/
	.pkg_sec{
		max-width: 100%;
		background: #222222;
		padding-top: 4rem;
		padding-bottom: 6rem;
	}
	.pkg_sec .pkg_sec_hd{
		color: #fff;
		font-size: 3.125rem;
		line-height: 3rem;
		font-family: 'Konexy' !important;
	}
	.pkg_sec .pkg_sec_subhd{
		color: #A7BEC3;
		font-size: 1.225rem;
		line-height: 1.75rem;
		margin-top: 2rem;
		font-family: 'Lato', sans-serif !important;
		margin-bottom: 4rem;
		text-align:center;
	}
	.pkg_sec .pkg_box{
		position: relative;
		padding: 1rem 0;
	}
	.pkg_cover{
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		display: flex;
		align-items: center;
		justify-content: center;
		font-family: 'Konexy' !important;
		color: #fff;
		font-size: 2.2rem;
		background: rgb(0, 0, 0, 0.8);
		z-index: 200;
	}
	.pkg_sec .pkg_box .txt1{
		color: #fff;
		font-size: 1.5rem;
		line-height: 1.75rem;
		font-family: 'Konexy' !important;
	}
	.pkg_sec .pkg_box .txt2{
		color: #A7BEC3;
		font-size: 1.05rem;
		line-height: 1.5rem;
		border-bottom: 1px solid #9CB6BB;
		width: 80%;
		display: block;
		margin: 0 auto;
		padding-bottom: 0.25rem;
		font-family: 'Konexy' !important;
	}
	.pkg_sec .pkg_box .pkg_img{
		margin-top: 1.5rem;
		height: 110px;
	}
	.pkg_sec .pkg_box .pkg_count{
		font-family: 'Konexy' !important;
		color: #fff;
		font-size: 0.875rem;
		line-height: 1rem;
		position: absolute;
		top: 94px;
		right: 34px;
	}
	.pkg_sec .pkg_box .pkg_count span.pkg_num{
		font-size: 1.5rem;
	}
	.pkg_sec .pkg_box .prev_prc{
		color: #A7BEC3;
		font-family: 'Lato', sans-serif !important;
		font-size: 1.125rem;
		line-height: 2rem;
		margin-top: 1.25rem;
	}
	.pkg_sec .pkg_box .prev_prc span{
		font-weight: bold;
		position: relative;
	}
	.pkg_sec .pkg_box .prev_prc span:after{
		content: "";
		position: absolute;
		width: 120%;
		height: 2px;
		background: #FF3614;
		top: 10px;
		left: -10%;
		transform: rotate(-28deg);
		-webkit-transform: rotate(-28deg);
		-moz-transform: rotate(-28deg);
		-ms-transform: rotate(-28deg);
		-o-transform: rotate(-28deg);
	}
	.pkg_sec .pkg_box .prc_now{
		border-top: 1px solid #9CB6BB;
		border-bottom: 1px solid #9CB6BB;
		width: 80%;
		display: block;
		margin: 1rem auto 0;
		padding: 0.5rem 0 0.25rem;
		color: #A7BEC3;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
		font-size: 0.875rem;
		line-height: 1rem;
	}
	.pkg_sec .pkg_box .prc_now span{
		font-family: 'Konexy' !important;
		color: #fff;
		font-size: 1.5rem;
		line-height: 2rem;
	}
	.pkg_sec .pkg_box .prc_now span span{
		font-size: 0.75rem;
	}
	.pkg_sec .pkg_box .save_prc{
		color: #A7BEC3;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
		font-size: 1rem;
		line-height: 1.5rem;
		padding-top: 0.5rem;
	}
	.pkg_sec .pkg_box .pkg_btn{
		margin-top: 2rem;
		width: 75%;
	}
	.pkg_sec .shp_txt{
		color: #fff;
		font-family: 'Lato', sans-serif !important;
		font-weight: 500;
		font-size: 0.625rem;
		line-height: 1.125rem;
		letter-spacing: 2px;
		margin-top: 4rem;
	}
	.faq { background: #fff;padding: 30px 70px; }
	.bs-example{
	margin: 20px;
	}
	.accordion .fa{
	margin-right: 0.5rem;
	}
	.faq h2 { font-family: 'Konexy' !important; font-size:36px;line-height: 48px;color: #000;}

	.card-header{ margin-bottom: 0;background-color: transparent; border-bottom: 1px solid #e9e9e9; }

	.accordion>.card { border: 0px solid rgba(0,0,0,.125); }

	.accordion .btn-link:hover , .accordion .btn-link {
		color: #333;
		text-decoration: none!important;
		font-size: 18px;
		font-weight: 700;
		font-family: 'Konexy' !important,sans-serif;
		text-align: left;
	}

	.accordion .card-body p {
		width: 95%;
		padding-top: 10px;
		padding-left: 10px;
		color: #333;
		line-height: 20px;
		font-family: "Lato",sans-serif;
	}

	/** Footer Styles **/
	footer{
		max-width: 100%;
		background: #1C1C1C;
		padding: 4rem 0 3rem;
	}
	footer .logo_img{
		width: 28%;
	}
	footer .fda-disclaimer{
		color: #fff;
		font-family: 'Lato', sans-serif !important;
		font-weight: 600;
		font-size: 1rem;
		line-height: 1.25rem;
		margin-top: 1rem;
	}
	footer .fda-disclaimer a{
		color: #fff;
	}
	footer .menu_links{
		margin-top: 2.5rem;
	}
	footer .menu_links li a{
		color: #fff;
		font-family: 'Konexy' !important;
		font-size: 0.75rem;
		line-height: 0.875rem;
		text-decoration: none;
		transition: all 0.3s linear;
		-webkit-transition: all 0.3s linear;
		-moz-transition: all 0.3s linear;
		-ms-transition: all 0.3s linear;
		-o-transition: all 0.3s linear;
	}
	footer .menu_links li a:hover, footer .menu_links li a:focus{
		color: rgba(255, 255, 255, 0.6);
		text-decoration: none;
	}
	footer .useful_links{
		margin-top: 1rem;
	}
	footer .useful_links li a{
		color: #fff;
		font-family: 'Lato', sans-serif !important;
		font-weight: 600;
		font-size: 0.75rem;
		line-height: 1.5rem;
		text-decoration: none;
		position: relative;
		transition: all 0.3s linear;
		-webkit-transition: all 0.3s linear;
		-moz-transition: all 0.3s linear;
		-ms-transition: all 0.3s linear;
		-o-transition: all 0.3s linear;
	}
	footer .useful_links li a:before{
		content: "";
		position: absolute;
		width: 10px;
		height: 1px;
		background: #fff;
		top: 50%;
		left: 0;
		opacity: 0;
	}
	footer .useful_links li a:hover, footer .useful_links li a:focus{
		text-decoration: none;
		padding-left: 1rem;
	}
	footer .useful_links li a:hover:before, footer .useful_links li a:focus~:before{
		opacity: 1;
	}
	footer .copyright{
		color: #648083;
		font-size: 0.625rem;
		line-height: 1rem;
		font-family: 'Source Code Pro', monospace;
		font-weight: 600;
		margin-left: 2.5rem;
		margin-top: 2.5rem;
	}
	footer .ftr_rgt p{
		color: #fff;
		font-family: 'Konexy' !important;
		font-size: 0.75rem;
		line-height: 0.875rem;
		cursor: pointer;
		margin-top: 11rem;
	}
	footer .ftr_rgt p img{
		vertical-align: bottom;
		margin-left: 1rem;
	}
	.show_mob{
		display:none;
	}

	.sec2_canvas_block{
		width: 378px;
		margin: 0 auto;
	}
	.canvas_sticky{
		position: fixed;
		top: 28px;
		width: 378px !important;
		/*right: 190px;*/
		transform: translateX(81px);
		-webkit-transform: translateX(81px);
		-moz-transform: translateX(81px);
		-ms-transform: translateX(81px);
		-o-transform: translateX(81px);
		margin: initial !important;
	}
	.canvas_fixed{
		position: absolute;
		top: 58rem;
		left: 0;
		right: 0;
	}

	/** Responsive Styles **/
	@media screen and (min-width: 1401px) and (max-width: 1500px){
		.sec1 .sec1_down .sec1_down_lt{
			width: 80%;
			margin-left: 12rem;
		}
	}

	@media screen and (min-width: 1501px) and (max-width: 1600px){
		.sec1 .sec1_down .sec1_down_lt{
			width: 76%;
			margin-left: 13rem;
		}
	}

	@media screen and (min-width: 1601px) and (max-width: 1700px){
		.sec1 .sec1_down .sec1_down_lt{
			width: 76%;
			margin-left: 13rem;
		}
	}

	@media screen and (min-width: 1701px) and (max-width: 1800px){
		.sec1 .sec1_down .sec1_down_lt{
			width: 70%;
			margin-left: 19rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt{
			width: 74%;
			margin-left: 20rem;
		}
	}

	@media screen and (min-width: 1801px){
		.sec1 .sec1_down .sec1_down_lt{
			width: 65%;
			margin-left: 24rem;
		}
	}

	@media screen and (min-width: 1367px) and (max-width: 1440px){
		.sec1 .txt2{
			font-size: 1.2125rem;
		}
	}

	@media screen and (min-width: 1200px) and (max-width: 1440px){
		.sec5 ul li:nth-child(4) img{
			width: 54px;
		}
	}

	@media screen and (min-width: 1280px) and (max-width: 1366px){
		.hero .hero_cont_box{
			margin-top: 0;
		}
		.hero .hero_txt .grnt_txt{
			margin-top: 1.25rem;
			margin-left: 0.5rem;
		}
		.sec1 .txt2{
			font-size: 20px;
line-height: 28px;
		}
		.sec1 .sec1_down .sec1_down_lt .txt2{
			margin-top: 1.5rem;
		}
		.sec2 .sec2_lt .sec2_btn{
			margin-left: 1.25rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li{
			margin: 0 0.75rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt .sec6_btn{
			margin-left: 1.25rem;
		}
	}

	@media screen and (min-width: 1200px) and (max-width: 1279px){
		.hero .hero_txt .hero_hd{
			padding-right: 0;
			font-size: 2.625rem;
		}
	}

	@media screen and (max-width: 1279px){
		.sec1 .sec1_down .sec1_down_lt{
			margin-left: 6rem;
		}
		.sec1{
			padding-bottom: 6rem;
		}
		.sec1 .sec1_down .sec1_down_rgt img{
			bottom: -8rem;
		}
		.sec2{
			padding-top: 8rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt{
			width: 90%;
			margin-left: 8rem;
		}
		.hero .hero_cont_box{
			margin-top: 7rem;
		}
	}

	@media screen and (min-width: 992px) and (max-width: 1199px){
		.navbar-nav .nav-item{
			margin-right: 0.5rem;
			margin-left: 0.5rem;
		}
		.hero .hero_txt .prod_overview{
			margin-top: 1.5rem;
		}
		.hero .hero_txt .hero_btn{
			margin-top: 1.5rem;
		}
		.hero .hero_txt .grnt_txt{
			margin-top: 1rem;
			margin-left: 0.5rem;
		}
		.sec2 .sec2_lt .sec2_btn{
			margin-left: 1.25rem;
		}
		.sec5 ul li:nth-child(4) img{
			width: 54px;
		}
		.sec6 .sec6_btm .sec6_btm_lt .sec6_btn{
			margin-left: 1.25rem;
		}
	}

	@media screen and (max-width: 1199px){
		.sec2_canvas_block{
			width: 88%;
			margin: 0 auto;
		}
		.canvas_sticky{
			width: 40% !important;
			right: 50px;
			margin: initial !important;
			transform: none;
			-webkit-transform: none;
			-moz-transform: none;
			-ms-transform: none;
			-o-transform: none;
		}
		.navbar{
			padding: 1rem 1rem 3rem;
		}
		.hero .hero_txt .hero_hd{
			font-size: 2rem;
			line-height: 2rem;
		}
		.sec1 .txt1{
			font-size: 1.5rem;
			line-height: 1.75rem;
		}
		.sec1 .sec1_up .sec1_up_rgt .txt1{
			margin-top: 3rem;
		}
		.sec1 .sec1_down .sec1_down_rgt img{
			bottom: -16rem;
		}
		.sec2{
			margin-top: 0;
		}
		.sec2 .sec2_lt .sec2_hd{
			font-size: 2.5rem;
			line-height: 2.5rem;
		}
		.sec2 .sec2_lt .burn .title img, .sec2 .sec2_lt .build .title img{
			height: 28px;
		}
		.sec2 .sec2_lt .burn .title, .sec2 .sec2_lt .build .title{
			align-items: center;
		}
		.grad_sec .watermark p{
			font-size: 6.5rem;
			line-height: 5.5rem;
		}
		.sec3 .txt1{
			font-size: 2.875rem;
			line-height: 3rem;
		}
		.sec3 .txt2 br.tab_hide{
			display: none;
		}
		.sec4 .works_box .txt1{
			font-size: 1.25rem;
		}
		.sec4 .works_box .txt2{
			font-size: 0.875rem;
			line-height: 1.75rem;
		}
		.sec4 .works_box1{
			margin-top: 4.25rem;
		}
		.sec4 .works_box3{
			margin-top: 12.5rem;
		}
		.sec5 .sec5_cont .sec5_hd{
			font-size: 2.5rem;
		}
		.sec5 .sec5_cont .step_sec .step_box{
			width: 70%;
		}
		.sec5 ul li{
			margin: 0 .5rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt{
			width: 100%;
			margin-left: 4rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li{
			margin: 0 0.625rem;
		}
		.pkg_sec .pkg_box .txt2{
			font-size: 0.875rem;
		}
		.pkg_sec .pkg_box .txt1{
			font-size: 1.25rem;
		}
		.pkg_sec .pkg_box .pkg_img{
			height: 100px;
		}
		.hero .hero_cont_box{
			margin-top: 5.5rem;
		}
	}

	@media screen and (max-width: 991px){
		.sec2_canvas_block{
			width: 93%;
			margin: 0 auto;
		}
		.canvas_sticky{
			width: 40% !important;
			right: 46px;
			margin: initial !important;
		}
		.canvas_fixed{
			top: 96rem;
		}
		.navbar-toggler{
			color: #fff;
			font-family:'Lato', sans-serif !important;
			font-weight: 700;
			line-height: 2.125rem;
			border: 0px none;
			border-bottom: 2px solid #FF3614;
			border-radius: 0;
			padding-left: 0;
			padding-right: 0;
		}
		.navbar{
			padding: 1rem;
		}
		.hero{
			padding-bottom: 3rem;
		}
		.hero .hero_txt .hero_hd{
			font-size: 1.5rem;
			line-height: 1.5rem;
			padding-right: 0;
		}
		.hero .hero_cont_box{
			margin-left: 0;
		}
		.hero .hero_txt .prod_overview{
			margin-top: 1rem;
		}
		.hero .hero_txt .hero_btn{
			margin-top: 1.5rem;
		}
		.hero .hero_txt .hero_btn{
			padding: 0.75rem 5.5rem;
		}
		.hero .hero_txt .grnt_txt{
			margin-top: 1rem;
		}
		.hero .hero_txt .prod_overview li span{
			width: 92%;
		}
		.sec1 .sec1_up .sec1_up_lt video{
			margin-top: -2.5rem;
		}
		.sec1 .sec1_video{
			margin-top: -2.5rem;
		}
		.sec1 .sec1_up .sec1_up_rgt .txt1{
			margin-top: 2rem;
		}
		.sec1 .txt2{
			font-size: 20px;
line-height: 28px;
		}
		.sec1 .sec1_up .sec1_up_rgt .txt2{
			margin-top: 1rem;
		}
		.sec1 .sec1_down .sec1_down_lt{
			width: 90%;
			margin-left: 2rem;
		}
		.sec1 .txt3 br{
			display: none;
		}
		.sec1 .txt3{
			line-height: 1.5rem;
			font-size: 1.25rem;
			margin-top: 1.5rem;
		}
		.sec1 .sec1_down .sec1_down_lt .txt2{
			margin-top: 1.5rem;
		}
		.sec1 .sec1_down .sec1_down_rgt img{
			bottom: -22rem;
		}
		.sec2{
			padding-top: 10rem;
		}
		.sec2 .sec2_lt .sec2_hd{
			font-size: 2rem;
			line-height: 2rem;
		}
		.sec2 .sec2_lt .sec2_txt{
			line-height: 1.45rem;
		}
		.sec2 .sec2_lt .burn .title img, .sec2 .sec2_lt .build .title img{
			height: 16px;
		}
		.sec2 .sec2_lt .burn .title p, .sec2 .sec2_lt .build .title p{
			font-size: 1rem;
			letter-spacing: 1px;
		}
		.sec2 .sec2_lt .burn .content p, .sec2 .sec2_lt .build .content p{
			font-size: 1rem;
			line-height: 1.5rem;
		}
		.sec2 .sec2_lt .burn{
			margin-top: 5rem;
		}
		.sec2 .sec2_lt .grnt_txt{
			margin-left: 0;
		}
		.grad_sec .watermark p{
			font-size: 4.5rem;
			line-height: 4rem;
		}
		.sec3 .txt1 br{
			display: none;
		}
		.sec3 .txt2{
			line-height: 1.75rem;
		}
		.sec4 .works_box .txt1{
			font-size: 0.9rem;
		}
		.sec4 .works_box .txt1 img{
			width: 26px;
		}
		.sec4 .works_box .txt2{
			font-size: 0.65rem;
			line-height: 1.5rem;
			margin-top: 0.5rem;
		}
		.sec4 .works_box1, .sec4 .works_box3{
			margin-bottom: 2rem;
		}
		.sec4 .works_box1{
			margin-top: 2.25rem;
		}
		.sec4 .works_box3{
			margin-top: 9rem;
		}
		.sec5 .sec5_cont .sec5_hd{
			padding-right: 0;
			font-size: 2rem;
			line-height: 2.25rem;
		}
		.sec5:before{
			height: 260px;
		}
		.sec5 .sec5_cont .step_sec{
			margin-top: 2rem;
		}
		.sec5 .sec5_cont .step_sec .step_box{
			width: 80%;
			margin-left: 4rem;
			margin-bottom: 4rem;
		}
		.sec5 .sec5_cont .step_sec .step_box:before{
			width: 50px;
			left: -64px;
		}
		.sec5 .sec5_cont .step_sec .step_box .step_name{
			font-size: 1.5rem;
		}
		.sec5 .sec5_cont .step_sec .step_box .step_txt{
			line-height: 1.75rem;
			margin-top: 1.5rem;
		}
		.sec5 ul li{
			margin: .5rem 2rem!important;
		}
		.sec5 ul li p{
			font-size: 0.75rem;
			letter-spacing: 1px;
		}
		/* .sec6 .sec6_top .sec6_top_lt video{
			margin-top: -3rem;
		} */
		.sec6 .sec6_top .sec6_top_lt video{
			margin-top: -2rem;
		}
		.sec6 .sec6_video{
			margin-top: -2rem;
		}
		.slick-dots{
			bottom: -50px;
		}
		.sec6 .sec6_btm .sec6_btm_lt{
			margin-left: 1.5rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt .txt1{
			font-size: 2rem;
			line-height: 2.5rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li{
			margin: 0 0.5rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li:last-child{
			margin-top: 1.5rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt .grnt_txt{
			margin-left: 0;
		}
		.pkg_sec .pkg_box .txt2{
			width: 100%;
		}
		.pkg_sec .pkg_box .txt1{
			font-size: 1.125rem;
		}
		.pkg_sec .pkg_box .pkg_count{
			right: 0;
		}
		.pkg_sec .pkg_box .pkg_btn{
			width: 100%;
		}
		.hero .hero_cont_box{
			margin-top: 5rem;
		}
		#pouch{
			margin-top: -67.5px;
		}
	}

	@media screen and (min-width: 768px) and (max-width: 991px){
		.hero .pre_text{
			font-size: 0.75rem;
		}
		.hero .hero_txt .prod_overview li span{
			font-size: 0.625rem;
			line-height: 1.25rem;
		}
		.hero .hero_txt .hero_hd{
			font-size: 1.25rem;
			line-height: 1.325rem;
		}
		.hero .hero_txt .grnt_txt{
			margin-left: 0.625rem;
		}
		.hero{
			padding-bottom: 0;
		}
		.sec1 .sec1_video{
			margin-top: -0.5rem;
		}
		.sec1 .sec1_down .sec1_down_rgt img{
			bottom: -20rem;
		}
		.sec2 .callout{
			margin: 2rem 0;
		}
		.sec2 .sec2_lt .sec2_btn{
			margin-left: 0.625rem;
		}
		.sec5 ul li:nth-child(4) img{
			width: 54px;
		}
		.sec6 .sec6_btm .sec6_btm_lt .sec6_btn{
			margin-left: 0.625rem;
		}
		.pkg_cover{
			font-size: 1.25rem;
		}
	}

	@media screen and (min-width: 801px) and (max-width: 991px){
		.sec1 .sec1_down .sec1_down_rgt img{
			bottom: -12rem;
		}
	}

	@media screen and (min-width: 768px) and (max-width: 991px){
		.navbar-collapse{
			position: absolute;
			z-index: 9999;
			top: 70px;
			left: 0px;
			width: 100%;
			background: #222222;
		}
		.sec6 .sec6_top .sec6_top_rgt .review_slider{
			margin-top: 3.5rem;
		}
	}

	@media screen and (min-width: 768px) and (max-width: 914px){
		.sec6 .sec6_btm .sec6_btm_lt ul li img{
			width: 46px;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li p{
			font-size: 0.5rem;
		} 

		#pouch { margin-top: -66px; }
	}

	@media screen and (max-width: 767px){
		.sec2_canvas_block{
			width: auto !important;
		}
		.canvas_sticky{
			position: static;
			top: initial;
			right: initial;
			width: auto !important;
		}
		.faq , .bs-example , .card-header{ padding: 0px; }
		.show_mob{
			display: inline-block!important;
		}
		.offer_bnr p span.mob_hide{
			display: none;
		}
		.offer_bnr p span.red_txt{
			display: block;
		}
		.offer_bnr p{
			font-size: 1.125rem;
			line-height: 1.5rem;
		}
		.hero{
			background: #222222;
			padding-bottom: 16rem;
		}
		.hero .video{
			display: none;
		}
		.hero .hero_cont{
			position: static;
		}
		.navbar-brand img{
			height: 22px;
		}
		.navbar-nav .nav-link{
			font-size: 1.25rem;
		}
		.navbar{
			padding: 1rem 1.5rem;
			background: #222222;
			border-bottom: 1px solid gray;
		}
		.grad_sec{height: 211px}

		.hero .hero_txt .hero_hd{
			font-size: 4rem;
			line-height: 4rem;
		}
		.hero .hero_cont_box{
			margin: 0 0 0 0;
		}
		.hero .hero_cont_box .hero_prod{
			width: 100%;
		}
		.hero .hero_txt .prod_overview{
			width: 90%;
			margin: 3rem auto 0;
		}
		.hero .hero_txt .prod_overview li{
			width: 100%;
			float: left;
			margin-bottom: 2rem;
		}
		.hero .hero_txt .prod_overview li:last-child{
			margin-bottom: 0;
		}
		.hero .hero_txt .prod_overview li img{
			float: left;
			width: 8%;
			position: relative;
			top: 10px;
		}
		.hero .hero_txt .prod_overview li span{
			float: left;
    width: 89%;
    margin-left: 0;
    font-size: 1.75rem;
    line-height: 2rem;
		}
		.cta_btn{
			width: 100%;
			font-size: 1.5rem;
			padding: 1.5rem;
			border-radius: 50px;
		}
		.grnt_txt{
			text-align: center;
			font-size: 1.5rem;
		}
		.hero .hero_txt .grnt_txt{
			margin-left: 0;
			margin-top: 2.5rem;
		}
		.hero .hero_txt .hero_btn{
			padding: 1.5rem;
			margin-top: 1rem;
		}
		.sec1_down_box .container-fluid{
			max-width: 540px;
		}
		.sec1 .sec1_up .sec1_up_lt video{
			margin-top: -7rem;
		}
		.sec1 .sec1_video{
			margin-top: -7rem;
		}
		.sec1 .txt1, .sec1 .txt2, .sec1 .txt3{
			/*text-align: center;*/
		}
		.sec1 .txt1 {
    font-size: 20px;
    line-height: 27px;
}
		.sec1 .txt2{
			font-size: 20px;
line-height: 28px;
		}
		.sec1 hr{
			border-color: #ABBDC2;
			margin-top: 6rem;
		}
		.sec1 .sec1_down .sec1_down_lt .txt3{
			font-size: 1.875rem;
			line-height: 2.5rem;
			padding: 0 2rem;
		}
		.sec1 .sec1_down .sec1_down_lt .txt2{
			margin-top: 1.5rem;
			padding: 0 0.5rem;
		}
		.sec1 .sec1_down .sec1_down_rgt img{
			position: relative;
			bottom: 0;
			margin-bottom: -12rem;
		}
		.sec1 .sec1_up .sec1_up_rgt .txt2{
			margin-top: 1.5rem;
		}
		.sec1 .sec1_up .sec1_up_rgt .txt1{
			margin-top: 4rem;
		}
		.sec1 .sec1_down .sec1_down_lt{
			width: 100%;
			margin-left: 0;
		}
		.sec2{
			padding-top: 12rem;
		}
		.sec2 .txt1{
			font-size: 2rem;
		}
		.sec2 .sec_hd_mob{
			font-size: 3rem;
			line-height: 3rem;
			margin-top: 5rem;
		}
		.sec2 .sec2_cont{
			margin-top: 2rem;
		}
		.sec2 .sec2_lt .sec2_txt{
			font-size: 1.2rem;
			line-height: 1.45rem;
			margin-top: 1.5rem;
		}
		.sec2 .sec2_lt .burn .title img, .sec2 .sec2_lt .build .title img{
			height: auto;
			width: 60%;
		}
		.sec2 .sec2_lt .burn .title, .sec2 .sec2_lt .build .title{
			padding: 1.5rem 0;
		}
		.sec2 .sec2_lt .burn{
			margin-top: 3rem;
		}
		.sec2 .sec2_lt .burn .title+p, .sec2 .sec2_lt .build .title+p{
			font-size: 1.875rem;
		}
		.sec2 .sec2_lt .burn .content p, .sec2 .sec2_lt .build .content p{
			font-size: 16px;
    line-height: 21px;
		}
		.sec2 .sec2_lt .build{
			margin-top: 3rem;
		}
		.sec2 .sec2_lt .sec2_btn{
			padding: 1.5rem;
		}
		.sec2 .sec2_lt .grnt_txt{
			font-size: 1.5rem;
		}
		.grad_sec video{
			display: none;
		}
		/*.grad_sec .grad_sec_txt{
			position: static;
			width: auto;
			height: auto;
		}
		.grad_sec .grad_sec_txt .container, .grad_sec .grad_sec_txt .row{
			height: auto;
		}*/
		.grad_sec{
			min-height: 211px;
			overflow: hidden;
			position: relative;
			z-index: inherit;
			padding: 0px;
		}
		.grad_sec .lazy{ position: relative!important; }

		.grad_sec .grad_sec_txt p{
			font-size: 2rem;
			line-height: 2rem;
			/*transform: translateY(calc(100% + 6rem));*/
		}
		.grad_sec .watermark p{
			font-size: 3.5rem;
			line-height: 3rem;
		}
		.grad_sec .watermark p.txt1{
			margin-left: -8px;
		}
		.grad_sec .watermark_left{
			left: -26px;
			bottom: 0.125rem;
		}
		.grad_sec .watermark_right{
			top: 0;
			right: -150px;
		}
		.sec3 .txt1{
			font-size: 2.175rem;
			line-height: 2.25rem;
		}
		.sec3 .txt2{
			font-size: 1.575rem;
			line-height: 2.5rem;
			text-align: left;
		}
		.sec4 .sec_hd{
			text-align: left !important;
		}
		.sec4{
			padding: 10rem 0;
		}
		.sec4 .sec4_subhd{
			text-align: left !important;
			line-height: 2.75rem;
			font-size: 1.875rem;
		}
		.sec4 .works_box1 .burn_icon, .sec4 .works_box2 .burn_icon, .sec4 .works_box3 .build_icon, .sec4 .works_box4 .build_icon{
			border-radius: 50%;
			margin-bottom: 1.5rem;
			width: 12%;
		}
		.sec4 .works_box .works_box_cont:before{
			width: 106%;
		}
		.sec4 .works_box .txt1{
			font-size: 2rem;
			padding-top: 3rem;
		}
		.sec4 .works_box .txt2{
			font-size: 2rem;
			line-height: 2.75rem;
			margin-top: 2rem;
		}
		.sec4 .works_box1, .sec4 .works_box2, .sec4 .works_box3, .sec4 .works_box4{
			margin-bottom: 6rem;
		}
		.sec4 .sec4_btn{
			margin-top: 4rem;
			padding: 1.5rem;
		}
		.sec4 .grnt_txt{
			font-size: 1.5rem;
		}
		.sec5 .sec5_cont .step_sec{
			padding: 3rem 0;
			margin-top: 13.875rem;
		}
		.sec5:before{
			height: 490px;
		}
		.sec5 .sec5_cont .step_sec .step_prod_img{
			margin-top: -11rem;
		}
		.sec5 .sec5_cont .step_sec .step_box1{
			margin-top: 8rem;
		}
		.sec5 .sec5_cont .step_sec .step_box{
			margin-left: 5rem;
			margin-bottom: 8rem;
		}
		.sec5 .sec5_cont .step_sec .step_box:before{
			left: -80px;
		}
		.sec5 .sec5_cont .step_sec .step_box .step_num{
			font-size: 1.5rem;
		}
		.sec5 .sec5_cont .step_sec .step_box .step_name{
			font-size: 2.325rem;
			line-height: 2.5rem;
			margin-top: 2.5rem;
		}
		.sec5 .sec5_cont .step_sec .step_box .step_txt{
			font-size: 1.75rem;
			line-height: 2.5rem;
			margin-top: 2.5rem;
		}
		.sec5 ul{
			text-align: left !important;
		}
		.sec5 ul li{
			display: block;
			margin: 0 0 2.5rem;
		}
		.sec5 ul li img, .sec5 ul li p{
			display: inline-block;
		}
		.sec5 ul li p br{
			display: none;
		}
		.sec5 ul li p{
			font-size: 1.5rem;
			line-height: 1.75rem;
		}
		.sec5 ul li img{
			width: 66px;
			margin-right: 2.5rem;
		}
		.sec5 .sec5_btn{
			padding: 1.5rem;
		}
		.sec5 .grnt_txt{
			font-size: 1.5rem;
			margin-top: 2.5rem;
		}
		.sec5{
			padding-bottom: 16rem;
		}
		.sec6 .sec6_top .sec6_top_lt video{
			margin-top: -24rem;
		}
		.sec6 .sec6_video{
			margin-top: -14rem;
		}
		.sec6 .sec6_top .sec6_top_rgt .review_slider{
			width: 100%;
			margin-left: initial;
		}
		.sec6 .sec6_top .sec6_top_rgt .review_slider .slide .rvw_txt{
			font-size: 2rem;
			line-height: 2.5rem;
		}
		.sec6 .sec6_top .sec6_top_rgt .review_slider .slide .author{
			margin-top: 2rem;
			font-size: 1.875rem;
			padding-left: 120px;
		}
		.slick-dots li button, .slick-dots li button:before{
			width: 8px;
			height: 8px;
		}
		.slick-dots li{
			margin: 0 20px;
		}
		.slick-dots{
			bottom: -90px;
		}
		.sec6 .sec6_btm .sec6_btm_lt{
			margin-left: 0;
			margin-top: 8rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt .txt1{
			font-size: 2.875rem;
			line-height: 3rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt .txt2{
			font-size: 2rem;
			line-height: 2.5rem;
			margin-top: 4rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul{
			margin-top: 4.5rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li{
			display: block;
			margin: 0 0 2.5rem !important;
			text-align: left !important;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li img, .sec6 .sec6_btm .sec6_btm_lt ul li p{
			display: inline-block;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li p br{
			display: none;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li p{
			font-size: 1.5rem;
			line-height: 1.75rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li img{
			width: 66px;
			margin-right: 2.5rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt .sec6_btn{
			padding: 1.5rem;
			margin-top: 6rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt .grnt_txt{
			font-size: 1.5rem;
			margin-top: 2.5rem;
		}
		.sec6 .sec6_btm .sec6_btm_rgt img{
			position: relative;
			width: 92%;
			margin-top: 10rem;
		}
		.pkg_sec .pkg_sec_subhd{
			margin-bottom: 0;
		}
		.pkg_sec .pkg_box .txt2{
			font-size: 1.875rem;
			line-height: 2.5rem;
			padding: 0.5rem 0 1.5rem;
		}
		.pkg_sec .pkg_box .txt1{
			font-size: 2.225rem;
			line-height: 2.5rem;
		}
		.pkg_sec .pkg_box .pkg_img{
			height: 250px;
			margin-top: 2.5rem;
		}
		.pkg_sec .pkg_box1 .pkg_img{
			margin-left: 6rem;
		}
		.pkg_sec .pkg_box2 .pkg_img{
			margin-left: 2rem;
		}
		.pkg_sec .pkg_box3 .pkg_img{
			margin-left: 9rem;
		}
		.pkg_sec .pkg_box .pkg_count{
			font-size: 1.5rem;
			line-height: 1.75rem;
			top: 150px;
			right: 10px;
		}
		.pkg_sec .pkg_box .pkg_count span.pkg_num{
			font-size: 2.5rem;
		}
		.pkg_sec .pkg_box .prev_prc{
			font-size: 1.75rem;
			margin-top: 3.5rem;
		}
		.pkg_sec .pkg_box .prev_prc span:after{
			top: 16px;
			left: -6%;
		}
		.pkg_sec .pkg_box .prc_now{
			width: 100%;
			margin: 3.5rem auto 0;
			padding: 2.5rem 0 1.25rem;
			font-size: 1.625rem;
		}
		.pkg_sec .pkg_box .prc_now span{
			font-size: 3.25rem;
			line-height: 4rem;
		}
		.pkg_sec .pkg_box .prc_now span span{
			font-size: 1.75rem;
		}
		.pkg_sec .pkg_box .save_prc{
			font-size: 1.75rem;
			line-height: 2.5rem;
			padding-top: 2rem;
		}
		.pkg_sec .pkg_box .pkg_btn{
			margin-top: 3.25rem;
		}
		.pkg_sec .pkg_box{
			margin-top: 9rem;
		}
		.pkg_sec{
			padding-bottom: 10rem;
		}
		footer .logo_img{
			width: 46%;
		}
		footer .menu_links li{
			display: block;
		}
		footer .menu_links li a{
			font-size: 1.125rem;
			line-height: 3.5rem;
		}
		footer .menu_links{
			margin-top: 4.5rem;
		}
		footer .useful_links{
			margin-top: 4rem;
		}
		footer .useful_links li a{
			text-transform: uppercase;
			font-size: 1.325rem;
			line-height: 3.5rem;
		}
		footer .ftr_rgt p{
			font-size: 1.25rem;
			line-height: 1.5rem;
			margin-top: 4rem;
		}
		footer .ftr_rgt p img{
			margin-left: 1.5rem;
			height: 110px;
		}
		footer .copyright{
			margin-left: 0;
			font-size: 1.5rem;
			line-height: 2rem;
			margin-top: 8rem;
		}

		.sec1 .sec1_down .sec1_down_rgt img { right: 7%; top: 30px; }
		.sec6 .sec6_btm .sec6_btm_rgt img{ right: 3%; }
	

	p.hero_hdsecond {
    font-size: 20px;
    color: #fff;
    font-family: Lato,sans-serif!important;
    line-height: 33px;
    padding: 0 0px 15px 0;
}
.bnrimage img {
    padding: 30px 0 0 0;
}
.sec1_video img {
    padding: 90px 0 0 0;
}
.boxes {
    margin: 0 0 30px 0;
}
      .boxes1 {
    margin: 0 0 30px 0;
}
p.headngintro {
    font-size: 40px;
}
p.headngintro {
    font-size: 40px;
}
.prorow ul {
    padding: 0 20px 0 25px;
}
.bross ul {
    padding: 10px 25px 10px 25px;
}
.bross p {
    padding: 20px 0 0 0px;
}
p.text2 {
    font-family: Konexy!important;
    font-size: 26px;
    line-height: 44px;
}
.faq h2 {
    font-family: Konexy!important;
    font-size: 28px;
    line-height: 48px;
    color: #000;
}
.product-featured-img {
    margin: 0 0 0 15px;
}

section#overview {
    padding: 0 0 0 0;
}
.hero .hero_txt .prod_overview li {
    padding: 0 0 25px 0;
}
ul.list-unstyled.prod_overview {
    padding: 0 15px 0 15px;
}
.bros {
    width: 100%;
    text-align: center;
    padding: 10px 0 0 0;
}
.innercol {
    margin: 0 0 25px 0;
}
#benefits .sec4_btn {
    width: 50%;
    text-align: center;
    font-size: 15px;
    margin: 0px auto;
}
section#benefits {
    padding: 40px 0 0 0;
}
.hero .hero_txt .hero_hd {
    font-size: 22px;
    line-height: 35px;
}
.why .txt1 {
    color: #222;
    font-size: 22px;
    line-height: 30px;
    font-family: Konexy!important;
}
.bs-example {
    margin: 0;
}
.accordion .btn-link, .accordion .btn-link:hover {
    color: #333;
    text-decoration: none!important;
    font-size: 11px;
}
	button .fa {
    font-size: 10px;
}
.card-body p {
    font-size: 13px;
}
.card-body button {
    padding: 10px 0 10px 0;
}
img.product-single__thumbnail-image {
    width: 100% !important;
    height: 100% !important;
    border: 1px solid;
}
.sec1_down_lt.animated.fadeInLeftShort.go {
    padding: 0 15px 0 15px;
}
.bigtext {
    color: #fff;
    text-align: center;
    font-size: 22px;
}
.bigtextleft {
    font-size: 22px;
    line-height: 30px;
}
.sec2_canvas_block img {
    position: relative;
}
.sec2 .sec2_rgt {
    position: relative;
    margin-top: 0;
}
.blackbgsec .txt1 {
    font-size: 22px;
    line-height: 30px;
}
p.text2 {
    font-size: 23px;
    line-height: 30px;
}
section#benefits {
    padding: 40px 0 40px 0;
}
p.togather {
    margin: 0 10px 25px 10px;
}
.hero .hero_txt .hero_hd{
		    font-size: 23px;
    line-height: 34px;
		}
		.hero .hero_txt .prod_overview{
			width: 100%;
		}
		.grnt_txt, .sec2 .sec2_lt .grnt_txt, .sec4 .grnt_txt, .sec5 .grnt_txt, .sec6 .sec6_btm .sec6_btm_lt .grnt_txt{
			font-size: 1rem;
		}
		.sec1 .sec1_down .sec1_down_lt .txt3{
			padding: 0;
		}
		.sec2 .sec2_lt .burn .title+p, .sec2 .sec2_lt .build .title+p{
			font-size: 1.125rem;
		}
		.grad_sec .grad_sec_txt p{
			font-size: 1.5rem;
			transform: translateY(calc(100% + 7.5rem));
		}
		.grad_sec{
			/*min-height: 450px;*/
		}
		.sec3 .txt1 {
    font-size: 21px;
    line-height: 25px;
}
		.sec3 .txt2{
			font-size: 1rem;
			line-height: 1.625rem;
		}
		.sec4 .works_box .txt2{
			font-size: 1rem;
		}
		.sec4 .works_box .txt1{
			font-size: 1.125rem;
		}
		.sec1 {
    padding-bottom: 3rem;
}
		.sec4{
			padding: 6rem 0;
		}
		.sec5 .sec5_mob_hd{
			font-size: 2rem;
			line-height: 2rem;
		}
		.sec5:before{
			height: 420px;
		}
		.sec5 .sec5_cont .step_sec{
			margin-top: 10.25rem;
		}
		.sec5 .sec5_cont .step_sec .step_prod_img{
			margin-top: -9rem;
		}
		.sec5 ul li img{
			width: 50px;
		}
		.sec5 ul li p{
			font-size: 1.05rem;
		}
		.sec5 ul li{
			margin: 0 0 1.5rem;
		}
		.sec5{
			padding-bottom: 22rem;
		}
		.sec6 .sec6_top .sec6_top_lt video{
			margin-top: -15rem;
		}
		.sec6 .sec6_video{
			margin-top: -15rem;
		}
		.sec6 .sec6_top .sec6_top_rgt .review_slider .slide .rvw_txt{
			font-size: 1.25rem;
			line-height: 1.75rem;
		}
		.sec6 .sec6_top .sec6_top_rgt .review_slider .slide .author{
			font-size: 1rem;
			padding-left: 105px;
		}
		.sec6 .sec6_btm .sec6_btm_lt{
			margin-top: 4rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt .txt2{
			font-size: 1.3rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li img{
			width: 50px;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li p{
			font-size: 1.05rem;
		}
		.sec6 .sec6_btm .sec6_btm_lt ul li{
			margin: 0 0 1.5rem !important;
		}
		.pkg_sec .pkg_box .pkg_img{
			height: 180px;
		}
		footer .menu_links li a{
			font-size: 0.75rem;
		}
		footer .useful_links li a{
			font-size: 0.875rem;
		}
		footer .ftr_rgt p{
			font-size: 0.75rem;
		}
		footer .ftr_rgt p img{
			height: 80px;
		}
	}

	
		  </style>
		</head>
		<body cz-shortcut-listen="true">

		<main>



		<section class="hero" id="overview">


		<div class="hero_cont animatedParent">


		<div class="hero_txt">
		<div class="container">
		<div class="row">
		<div class="col-md-12 textcentre">
		<p class="pre_text">When You Follow The Science Getting Into Shape Is Easy...</p>
		<p class="text-uppercase1 hero_hd">How To Burn More Fat, Build More Lean Muscle And Jump Start Your Metabolism In Just 30 Seconds Per Day...</p>


		</div>

		</div>
		<div class="row">


		<div class="col-md-7">
		<div class="hero_cont_box">
		<p class="hero_hdsecond"> Build more lean healthy muscle faster between workouts
		 more sustainable energy-Curb your cravings
		</p>
		<ul class="list-unstyled prod_overview">
		<li>
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/muscle_cb963039-75b1-4b0b-bbad-16e7b9562413.svg?v=1632920656" alt="Arrow" class="arw_img">
		<span class="text-uppercase1">5 unique protein sources to flood your body with highly absorbable protein</span>
		</li>
		<li>

		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/male-gym.svg?v=1632920656" alt="Arrow" class="arw_img">
		<span class="text-uppercase1">Enhances your workouts, fills you with usable and sustainable  energy and amplifies recovery</span>
		</li>
		<li>
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/lose-weight.svg?v=1632920656" alt="Arrow" class="arw_img">

		<span class="text-uppercase1">Maximizes weight loss, increases muscle growth, accelerates and controls your appetite</span>
		</li>

		</ul>
		<button onclick="myFunction();" class="cta_btn hero_btn text-uppercase">Try It Today</button>
		</div>
		</div>

		<div class="col-md-5">
		<div class="bnrimage">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/newpr.png?v=1635157793">
		</div>
		</div>


		</div>
		</div>
		</div>
		</div>
		</section>


		<section class="sec1">
		<div class="container">
		<div class="sec1_up">
		<div class="row">
		<div class="col-md-5 animatedParent">
		<div class="sec1_up_lt animated fadeInLeftShort">

		<div class="sec1_video" style="position:relative;"><img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/secondrights.png?v=1632922251"></div>
		</div>
		</div>
		<div class="col-md-7 animatedParent">
		<div class="sec1_up_rgt animated fadeInRight">
		<p class="txt1 text-uppercase">Premium Protein = Premium Results</p>
		<p class="txt2">Losing weight and building muscle doesn’t have to be complicated.
		  In fact, when you follow the science it’s actually pretty simple.
		  And thanks to a recent protein delivery  breakthrough. 

		 </p>
		<p class="txt2">It’s NOW easier than ever to get the body of your dreams and do it in a fraction of the time. 
		  That’s because when your body utilizes protein efficiently it has the uncanny ability to help you burn MORE fat and build MORE lean muscle faster than ever before. 
		  When you consume the RIGHT protein source, you prime your body to lose more fat, build more muscle and kickstart your metabolism on every level.

		</p>
		<!-- <p class="txt2">Allowing you to immediately MULTIPLY your results from 
		diet and exercise...
		 </p> -->
		</div>
		</div>
		</div>
		</div>
		</div>
		</section>
		<section class="sec3 ">
		<div class="container text-center">
		<div class="row justify-content-center animatedParent">
		<div class="col-md-12 animated fadeInDownShort go">
		<p class="text-uppercase txt1">Here’s What People<br class="show_mob"><br> Are Saying!</p>
		<p class="sbtxt">Dont just take our words for it.Hear it directly form our happy clients.</p>

		<div class="row testimonials">
		<div class="col-md-4">
	<div class="boxes">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3473-modified_ece1bc38-9fb2-4ff9-805d-918c5be0e75b.png?v=1634216951">
		<p>“Best protein I’ve ever used. You can really feel the difference. I  just feel healthier after I take it.”
      </p>
		<br/>
		<p>Thomas W
</p>

		</div> 

		</div>

		<div class="col-md-4">
		<div class="boxes">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3476-modified_30a10987-16a0-4f23-ad0d-79069a745985.png?v=1634216951">
		<p>“This protein works. I’ve always taken protein but couldn’t really tell if  it was working. Yours is different, I can actually see and feel a huge difference in my body. ”
</p>
		<br/>
		<p>Olivia N.</p>
 		</div> 

		</div>
		<div class="col-md-4">
	<div class="boxes">
<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3475-modified_1_f9c52767-1921-4636-9deb-dcf322c8c09c.png?v=1634216951
		">
 <p>
   “Tastes great, mixes easily and doesn’t make me feel bloated or gassy. That alone makes this a great protein, but I’m definitely leaner too which is awesome.”

      </p>		<br/>
		<p> Mercy P.

</p>

		</div> 

		</div>



		</div>




		</div>
		</div>
		</div>
		</section>

		<section class="blackbg">
		<div class="container animatedParent">
		<p class="txt1 text-uppercase text-center">
		Fuel Your Workouts And Your Recovery With The Most Advanced Protein On The Market And Discover The Real Power Of Protein
		</p>



		<div class="row steps animated fadeInDownShort go">
		<div class="col-md-6">
		<img id="myImage" src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/dcs.png?v=1632920656">

		</div>
		<div class="col-md-6">
		<div class="bros">
		<p id="toprght" class="toprght" onclick="doSomething();">
		Burns up to 3X More Fat and <br/>accelerates your metabolism  
		</p>
		<p id="toprghtsec" onclick="doSomethingElse();">
		Fuels muscle growth and<br/> enhances recovery
		</p>
		<p id="toprghtthird" onclick="doSomethingthird();">
		Curbs cravings and keeps you feeling full
		</p>
		</div>
		</div>
		</div>
		</div>
		</section>







		<section class="why">

		<div class="sec1_down_box">
		<div class="container">
		<div class="sec1_down">
		<!--div class="row animatedParent">
		  <div class="container animated fadeInDownShort go">
			<div class="col-md-7">
			<p class="txt1 text-uppercase">Why Most Protein Sources Are Flawed
		</p>
			</div>
			</div>
			</div-->
		<div class="row">
		<div class="col-md-7 animatedParent">
		<div class="sec1_down_lt animated fadeInLeftShort">
		<p class="txt1 text-uppercase">Why Most Protein Sources Are Flawed
		</p>
		<p class="txt2">The majority of protein supplements on the market are pretty much worthless.
		And there’s a reason for that. You see, the protein sources used by these large manufacturers are very poor in quality. And if that weren’t bad enough, these protein sources are almost impossible for your body to absorb. 
		</p>
		<p class="txt2">The fact is most of the big suppliers in the protein supplement industry are owned by BIG FOOD and just like their parent companies they’re driven by one thing…Money.
		</p>
		<p class="txt2">Put simply, they are looking for the cheapest, most profitable way to deliver protein so that they can maintain their HEFTY profit margins.  
		</p>
		<p class="txt2">But if you want to use protein to help you lose weight, build muscle, improve your energy, balance your blood sugar AND fight off cravings...Then you need to make sure it's the RIGHT KIND of protein. Otherwise you’re just wasting your money.
		</p>
		</div>
		</div>
		<div class="col-md-5 pr-0 text-right animatedParent ">
		<div class="sec1_down_rgt ">
		<img alt="Mike Tyson" class="img-fluid d-block ml-auto lazy" src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/prolean-dc-img.png?v=1635344338">
		</div>
		</div>
		</div>
		</div>
		</div>
		</div>
		</section>



		<section class="sec2" id="benefits">
		<div class="container animatedParent">
		<p class="text-center text-uppercase txt1 animated fadeInDownShort">Introducing</p>
		<p class="headngintro">ProLean</p>
		<p class="bigtext">Premium Protein for people <br>who demand the best quality <br>for their money.
		</p>
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/3proline.png?v=1635157037">

			<div class="row animatedParent">
			
			
			<div class="col-md-4">
			<div class="innercol">
<!-- 		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/img1-testimonial.png?v=1632920656"> -->
		<p>
		3 sources of whey protein for short, medium and long term protein needs
		</p>
		</div>

		</div>	
			<div class="col-md-4">
			<div class="innercol">
<!-- 		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/img1-testimonial.png?v=1632920656"> -->
		<p>Casein protein delivers amino acids to your body for up to 12 hours</p>

		</div>
		</div>	


		<div class="col-md-4">
		<div class="innercol">
<!-- 		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/img1-testimonial.png?v=1632920656"> -->
		<p>Glutamine to enhance nitrogen transport and aid in protein delivery</p>
		</div>

		</div>


			</div>
			<p class="togather">Calcium Caseinate should be in its own bullet box so it should be 4 across.</p>
			
			</div>

		<button onclick="myFunction();" class="cta_btn sec4_btn text-uppercase d-block mx-auto">Try It Today</button>

		</section>





























		<section class="bgs">
		<div class="container">
		<div class="row">
		<div class="col-md-6">
		<p class="meet">Meet The<br/> LIFERENU Team</p>
		<p>
		DC and Sarah Fawcett are both certified personal trainers, nutritionists and the proud parents of two beautiful children, two goofy and loving boxers and a french bulldog. They’re also  bodybuilding and physique competition champions. 
		<p><br/>
		<p>And  they’re both over 40.  Their passion for health and fitness has fueled the creation of a fitness and nutrition brand that embraces the latest in scientific research, while pushing the boundaries of innovation. And their Prolean formula is no  different..</p>

		</div>

		<div class="col-md-6">



		</div>

		</div>
		</div>


		</section>

          <section class="sec30 ">
		<div class="container text-center">
		<div class="row justify-content-center animatedParent">
		<div class="col-md-10 animated fadeInDownShort">
		<p class="text-uppercase txt1">Why Prolean Is The Most <br class="show_mob"><br>Advanced Protein On The Market</p>
		<p>ProLean is made with 100% all-natural ingredients and includes 5 powerful protein sources along with glutamine to provide a superior protein delivery system that gives your body the protein it needs to maximize weight loss, increase muscle growth, accelerate recovery and control your appetite. It was designed to provide extra fat burning and muscle-building power WITHOUT an ounce of extra work and WITHOUT starving yourself. 
		</p>
		<p><strong>Build More Muscle And Lose Up To 3X More Fat Faster Than You Ever Thought Possible...</strong></p>
		<p>According to the European Food Information Council, protein is by far the most effective nutrient for preventing hunger. Protein also supports healthy blood sugar which keeps you from going through those energy high’s and low’s throughout the day and it helps you fight off sugar cravings.</p>
		<p>Bottom line...nothing helps you keep your energy levels more stable throughout the day than high quality protein.</p>
		<p>Plus, eating more protein burns more calories too. That’s because protein requires more energy for your body to digest than both carbohydrates and fat. In fact your body uses a full 20%-30% of the total calories in protein just to digest it. What that means is that by simply upping your protein intake, you have the potential to burn up to three times as many calories!
		</p>
		<p><strong>Which means you lose more weight, faster.</strong>
		</p>
		<p>In one recent study published in The American Journal of Clinical Nutrition, researchers confirmed that eating more protein significantly enhances the fat-burning effect. And with the right protein, like the kind you’ll find in Prolean you can burn EVEN more fat. Up to 3X more.</p>

		</div>
		</div>
		</div>
		</section>
		<section class="prework">
		<div class="container animated fadeInDownShort go">


		<p class="textpro">Wondering if ProLean is a good for you?</p>
		<p class="text3">“ProLean is for you if”...</p>
		<div class="row prorow animatedParent">
		<div class="col-md-5">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/prolean.png?v=1635156857">
		</div>
		<div class="col-md-7">
		<ul>
		<li>You demand more from your protein and only want the best for your body. </li>
		<li>You want to maximize muscle growth, strength and recover faster.</li>
		<li>You want the advantage of real science-backed protein with proven results. </li>
		</div>

		</div>
		</section>




		<section class="sec2" id="benefits">
		<div class="container animatedParent">
		<p class="text-center text-uppercase txt1 animated fadeInDownShort go">BENEFITS OF</p>

		<p class="headngintro">ProLean...</p>
		<div class="sec2_cont">
		<div class="row">
		<div class="col-md-6 order-2 order-md-1 animatedParent">
		<div class="sec2_lt animated fadeInDownShort go">
		<p class="bigtextleft"> ProLean Was Specifically Designed To Accelerate Fat Loss, And Boost Muscle Growth While Enhancing Recovery…</p>
		<p>It was designed to provide extra fat burning and muscle-building power WITHOUT an ounce of extra work and WITHOUT starving yourself. ProLean has become the go-to protein source for thousands of people across the country who demand the best quality for their money. 
		There’s simply nothing more effective at melting body fat, building lean healthy muscle, and boosting your energy than ProLean.
		 </p>


		<div class="burn">
		<div class="title d-flex justify-content-between">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/LifeRenu_2.svg?v=1633522592">

		<p class="text-uppercase d-none d-md-block">Go longer & stronger </p>
		</div>
		<p class="text-uppercase d-block d-md-none">Go longer & stronger </p>
		<div class="content">
		<p class="testup">Whey protein concentrate provides a more complete nutrient profile and maintains the natural presence of cofactors, amino acids and essential nutrients.</p>
		<p class="sec2_txt">Micellar Casein contains a rich spread of amino acids and it breaks down much more slowly than whey. 
		This means it can deliver amino acids to your body for up to 12 hours! Making it a perfect bedtime protein.
		</p>
		</div>
		</div>
		<div class="build">
		<div class="title d-flex justify-content-between">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/LifeRenu_1.svg?v=1633522592">
		<p class="text-uppercase d-none d-md-block">Increase Performance</p>
		</div>
		<p class="text-uppercase d-block d-md-none">Increase Performance</p>
		<div class="content">
		<p class="testup">Whey protein isolate is lower in carbs, fat, and lactose than other forms of whey. It’s also the purest form of whey protein and it’s super easy to digest.</p>
		<p class="sec2_txt">Calcium Caseinate is a slow digesting protein source that provides a steady release of amino acids which helps to optimize muscle recovery and growth.</p>
		</div>
		</div>


		<div class="build">
		<div class="title d-flex justify-content-between">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/LifeRenu.svg?v=1633522592">
		<p class="text-uppercase d-none d-md-block">Boost Performance </p>
		</div>
		<p class="text-uppercase d-block d-md-none">Boost Performance </p>
		<div class="content">
		<p class="testup">Whey protein hydrolysate is essentially pre-digested, making it easier to absorb. It also contains more of the important key factors associated with protein synthesis.</p>
		<p class="sec2_txt">Glutamine is the single most abundant amino acid in the body and aids in nitrogen transport. It helps move protein into the muscle cells in order to aid in muscle growth and recovery.</p>
		</div>
		</div>

		<div class="btntry">
		<button onclick="myFunction();"class="cta_btn sec2_btn text-uppercase">Try It Today</button><br/>
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Under_Button_SSL.svg?v=1633522485" class="ssls">
		</div>
		</div>
		</div>
		<div class="col-md-6 order-1 order-md-2">
		<div class="sec2_rgt">
		<img alt="Build Burn" class="img-fluid d-block ml-auto burn_build lazy" src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/build_burn_white.png?v=1632922394">
		<div class="sec2_canvas_block">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/plr.png?v=1635157317">
		</div>

		</div>
		</div>
		</div>
		</div>
		</div>
		</section>


		<section class="sec3 ">
		<div class="container text-center">
		<div class="row justify-content-center animatedParent">
		<div class="col-md-12 animated fadeInDownShort go">
		<p class="text-uppercase txt1">Here’s What People<br class="show_mob"><br> Are Saying!</p>
		<p class="sbtxt">Dont just take our words for it.Hear it directly form our happy clients.</p>

		<div class="row testimonials">
		<div class="col-md-4">
	<div class="boxes1">
		<!--img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3473-modified_ece1bc38-9fb2-4ff9-805d-918c5be0e75b.png?v=1634216951"-->
 <p>“I used to believe that all protein powders were the same, but not anymore.Yours is by far the highest quality protein I’ve ever used and my results prove it.”
      </p>
		<br/>
		<p>Hank T., Tucson, AZ
 </p>

		</div> 

		</div>

		<div class="col-md-4">
		<div class="boxes1">
		<!--img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3476-modified_30a10987-16a0-4f23-ad0d-79069a745985.png?v=1634216951"-->
<p>“I’ve dropped at least 5 pounds of pure fat in just the last 30 days alone. The funny thing is, the only change I made was adding your protein to my routine. Powerful stuff!”
          </p>
		<br/>
		<p>Kevin, H., Tampa, FL
</p>

		</div> 

		</div>
		<div class="col-md-4">
	<div class="boxes1">
<!--img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3475-modified_1_f9c52767-1921-4636-9deb-dcf322c8c09c.png?v=1634216951
		"-->
		<p>
“I don’t usually write reviews, but felt I should reach out and tell you just how awesome your protein is. I’ve been struggling to lose weight for years and since I started using your product I’m down 14 pounds in just 2 months. That’s a big deal!
 		</p>
		<br/>
		<p>Rita M., Roanoke, VA

</p>

		</div> 

		</div>



		</div>




		</div>
		</div>
		</div>
		</section>

		<section class="blackbgsec">
		<div class="container animated fadeInDownShort go">
		<p class="txt1 text-uppercase text-center">
		Every bottle of Pro Lean is made right <br>here in the United States in a <br>GMP-certified facility.   </p>



		<div class="row steps">
		<div class="col-md-6">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/prolenans.png?v=1635157072">

		</div>
		<div class="col-md-6">
		<div class="bross">
		<p class="brosstop">That means we take our manufacturing process seriously…
		</p>
		<ul>
		<li>
		Each serving packs 25 grams of powerful highly absorbable protein.
		</li>
		<li>
		Every batch is rigorously tested by an independent third party for potency and purity.
		</li>
		<li>
		Prolean contains 5 protein sources designed to fuel muscle growth, accelerate fat loss and boost recovery and repair.  </li>
		</ul>
		<br/>
		<button onclick="myFunction();"class="cta_btn sec2_btn text-uppercase">Try It Today</button>
		</div>
		</div>
		</div>
		</div>
		</section>







		<section class="sec3 ">
		<div class="container text-center">
		<div class="row justify-content-center animatedParent">
		<div class="col-md-12 animated fadeInDownShort go">
		<p class="text-uppercase txt1">Here’s What People<br class="show_mob"><br> Are Saying!</p>
		<p class="sbtxt">Dont just take our words for it.Hear it directly form our happy clients.</p>

		<div class="row testimonials">
		<div class="col-md-4">
	<div class="boxes1">
		<!--img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3473-modified_ece1bc38-9fb2-4ff9-805d-918c5be0e75b.png?v=1634216951"-->
		<p>I’ve tried a lot of proteins through the years, and there’s just something different about yours. I feel so much stronger.
		</p>
		<br/>
		<p>Frank K., Seattle, WA</p>

		</div> 
 
		</div>

		<div class="col-md-4">
		<div class="boxes1">
		<!--img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3476-modified_30a10987-16a0-4f23-ad0d-79069a745985.png?v=1634216951"-->
		<p>Your protein is the best! I’m loving the boost it's giving me in the gym and I’m definitely feeling leaner too.

		</p>
		<br/>
		<p>Mark P., Mesa, AZ</p>

		</div> 

		</div>
		<div class="col-md-4">
	<div class="boxes1">
<!--img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3475-modified_1_f9c52767-1921-4636-9deb-dcf322c8c09c.png?v=1634216951
		"-->
<!-- 		<p>
		I’ve tried dozens of pre-workouts and I can honestly say that your’s is the best. My workouts have been on fire and my recovery between workouts is off the hook. Oh and by the way, it’s delicious too!
 		</p> -->
      <p> “By far the highest quality protein I’ve ever used. This stuff is every bit as good as you said it was. I love the taste too.”
</p>
		<br/>
		<p> Richard J., Boise, ID</p>

		</div> 

		</div>



		</div>




		</div>
		</div>
		</div>
		</section>
		<section class="secblack">
		<div class="container text-center">
		<div class="row justify-content-center animatedParent">
		<div class="col-md-11">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Grey-Logo.png?v=1632920656">
		<p class="text-uppercase txt1">Limited Supply...</p>
		<!--p class="txt2">If you don’t see the 3 bottle or 6 bottle options below, that means we are running very low on inventory and we need to limit current orders of ProLEAN to just 1 bottle per customer.
		 </p>
		<p>If you DO see the 3 bottle and 6 bottle options… We suggest that you take advantage of one of those options while you can because tomorrow, they may be gone.
		 </p-->
          <p>If you see the join the waiting list button below it means we are currently out of inventory. 
          </p>
 <p>If you DO see the option to buy ProLean it means we still have it in stock. </p>

<p>We suggest that you take advantage of it while you can because tomorrow, they may be gone. </p>

<p>I know you’re going to love ProLean and please don't forget to send me your success story because seeing all of our members’ incredible results is the best part of my day and it's the driving force behind why we do this.</p>

<p>Order your supply of ProLean while you can and if you do see the wait list button below, go ahead and leave your email address and you’ll be notified when a new shipment comes in.

Don’t let another day go by without seeing how the difference ProLean can make.
</p>
 		</div>
		</div>
		</div>
		</section>


		<section class="secgray">
		<div class="container text-center">
		<div class="row justify-content-center animatedParent">
		<div class="col-md-10 animated fadeInDownShort">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/100percent.png?v=1632920656">
		<p class="text-uppercase txt1">You’re Going To Love ProLean We Guarantee It!

		</p>
		<p class="txt2">Here at LIFE RENU, we are so sure that ProLean will help you lose weight, build muscle and feel amazing. We are offering you a money-back guarantee if you don't see the desired results.</p>
		<p>Try ProLean for a full 60-days, if you’re not pleased by your results, email us and we will promptly refund 100% of your purchase price. No questions asked. </p>
		<p>That’s right, there are no impossible-to-meet conditions with this guarantee. If you are not pleased for any reason, or no reason at all, just contact us and we will give you a 100% refund.
		</p>

		</div>
		</div>
		</div>
		</section>


		<section class="eight">
		<div class="container">

		<p class="text2">You Won’t Find ProLean Anywhere Else</p>
		<p>We’d rather not get ProLean mixed into the shelves with other protein powders... because quite frankly, this breakthrough in protein delivery is in a class of its own. Other companies design their proteins using inferior, hard to absorb ingredients that do nothing to help you burn more fat or build more muscle instead they just upset your stomach and leave you feeling gassy and bloated. Bottom line: Nothing works like ProLean.
		</p>
		<br/>
		<p class="text2">Grab Your Supply Of ProLean Today And See For Yourself The Difference Premium Protein Can Make
		</p>


		</div>
		</section>




		


		<section class="faq" id="faqsection">
		<div class="container">
		<div class="row">
		<div class="col-12">
		<h2 class="text-center font-weight mt-3 mt-md-5 mb-md-5 mb-3"> Frequently Asked Questions </h2>
		<div class="bs-example">
		<div class="accordion" id="accordionExample">
		<div class="card">
		<div class="card-header" id="headingOne">
		<h2 class="mb-0">
		<button type="button" class="btn btn-link" data-toggle="collapse" data-target="#collapseOne"><i class="fa fa-plus"></i> Why is Prolean better than other proteins?</button>
		</h2>
		</div>
		<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
		<div class="card-body">
		<p>
		Prolean is fortified with 5 powerful protein sources to provide a wide range of long and short-term benefits.</p>
		<p>
		Including…</p>
		<p>
		Enhancing the recovery process…</p>
		<p>Speeding up your fat-burning metabolism…</p>
		<p>And it helps you build more lean muscle.</p>
		<p>
		These 5 protein sources also curb your appetite by balancing your blood sugar and crush your cravings for sugar.
		  </p>
		<button onclick="myFunction();"class="cta_btn sec2_btn text-uppercase">Try It Today</button>
		</div>
		</div>
		</div>
		<div class="card">
		<div class="card-header" id="headingThree">
		<h2 class="mb-0">
		<button type="button" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree"><i class="fa fa-plus"></i> What type of protein does ProLean contain?</button>
		</h2>
		</div>
		<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
		<div class="card-body">
		<p>For starters, Prolean contains 3 types of whey protein...</p>
		<p>
		The first type is called whey protein concentrate which provides a more complete nutrient profile and maintains the natural presence of cofactors, amino acids, and essential nutrients.
		</p><p>
		The next type of whey protein is something called whey protein isolate. It’s the purest form of whey protein and it’s super easy to digest due to its low lactose content. 
		</p><p>
		The third type of whey protein is something called whey protein hydrolysate which is essentially pre-digested, making it more rapidly absorbed in the gut and at a much higher rate.
		</p><p>
		It also contains  Micellar Casein a dairy protein that breaks down much more slowly than whey. This means it can deliver amino acids to your body for up to 12 hours!
		</p><p>
		And Calcium Caseinate, another slow-digesting protein source that provides a steady release of amino acids which helps to optimize muscle recovery and growth.
		</p><p>
		Finally to make it even better we added a therapeutic dose of glutamine. </p>
		<p>
		Glutamine aids in nitrogen transport which helps move protein into the muscle cells in order to aid in muscle growth and recovery.
		</p>

		<p></p>
		<p><button onclick="myFunction();"class="cta_btn sec2_btn text-uppercase">Try It Today</button></p>
		</div>
		</div>
		</div>
		<div class="card">
		<div class="card-header" id="headingFour">
		<h2 class="mb-0">
		<button type="button" class="btn btn-link" data-toggle="collapse" data-target="#collapsFour"><i class="fa fa-plus"></i> What are the terms of the guarantee again?</button>
		</h2>
		</div>
		<div id="collapsFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
		<div class="card-body">
		<p>Our guarantee is super straightforward.  You have a full 60 days to order Prolean and try it out for yourself…
		</p>
		<p>And if you don’t love your experience with this metabolism-boosting and muscle-supporting breakthrough premium protein…</p>
		<p> Simply call or email my U.S. Based customer support team…
		</p>
		<p>And we’ll refund your entire order with no questions asked. </p>

		<p><button onclick="myFunction();"class="cta_btn sec2_btn text-uppercase">Try It Today</button></p>
		</div>
		</div>
		</div>
		<div class="card">
		<div class="card-header" id="headingFive">
		<h2 class="mb-0">
		<button type="button" class="btn btn-link" data-toggle="collapse" data-target="#collapsFive"><i class="fa fa-plus"></i> Does Prolean Come In Different Flavors?</button>
		</h2>
		</div>
		<div id="collapsFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordionExample">
		<div class="card-body">
		<p>When you place your order for Prolean, you’ll be able to choose from four delicious different flavors…</p>
		<p>Vanilla, Fruity Cereal, Double Chocolate, and Chocolate Peanut Butter Cup.</p>
		<p>You can’t go wrong with any of these options, they are all ridiculously delicious.
		 </p>
		<p><button onclick="myFunction();"class="cta_btn sec2_btn text-uppercase">Try It Today</button></p>
		</div>
		</div>
		</div>
		<div class="card">
		<div class="card-header" id="headingSix">
		<h2 class="mb-0">
		<button type="button" class="btn btn-link" data-toggle="collapse" data-target="#collapsSix"><i class="fa fa-plus"></i>Okay, I’m ready. What now?</button>
		</h2>
		</div>
		<div id="collapsSix" class="collapse" aria-labelledby="headingSix" data-parent="#accordionExample">
		<div class="card-body">
		<p>This is the fun part! </p>
		<p>Just click on one of the packages below and place your order.
		</p>
		<p>You’ll then go to our secure checkout page, where you’ll enter your basic details… </p>
		<p>And after you’re finished…</p>
		<p>Your order of Prolean will be sent out to you in just 3-5 business days
		</p>
		<p>And remember, you’re covered by that 60 Day, 100% Money Back Guarantee too.
		</p>
		<p><button onclick="myFunction();"class="cta_btn sec2_btn text-uppercase">Try It Today</button></p>
		</div>
		</div>
		</div>


		</div>
		</div>
		</div>
		</div>
		</div>
		</section>


		
		  <div id="offer-divnew">
		  {% section 'product-nitro' %}
		  </div>
	<section class="sec3 ">
		<div class="container text-center">
		<div class="row justify-content-center animatedParent">
		<div class="col-md-12 animated fadeInDownShort go">
		<p class="text-uppercase txt1">Here’s What People<br class="show_mob"><br> Are Saying!</p>
		<p class="sbtxt">Dont just take our words for it.Hear it directly form our happy clients.</p>

		<div class="row testimonials">
		<div class="col-md-4">
	<div class="boxes1">
<!--img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3473-modified_ece1bc38-9fb2-4ff9-805d-918c5be0e75b.png?v=1634216951"-->
		<p>“Love it! It mixes really well, taste great and has everything I need all in one place.”
		</p>
		<br/>
		<p>Sandy K., Mesa, AZ</p>

		</div> 

		</div>

		<div class="col-md-4">
		<div class="boxes1">
		<!--img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3476-modified_30a10987-16a0-4f23-ad0d-79069a745985.png?v=1634216951"-->
		<p>“This is a premium protein for sure. It tastes amazing, and really packs a punch. I’ve been using it for 2 months and it’s made a huge difference!

		</p>
		<br/>
		<p>Kyle K., Canton, OH</p>

		</div> 

		</div>
		<div class="col-md-4">
	<div class="boxes1">
<!--img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3475-modified_1_f9c52767-1921-4636-9deb-dcf322c8c09c.png?v=1634216951
		"-->
		<p>
“I have tried a lot of proteins and most take terrible and upset your stomach. Prolean is by far the best I’ve ever used. It’s SO tasty it makes it easy to stay healthy.”
 		</p>
		<br/>
		<p>Amanda B., Naples, FL</p>

		</div> 

		</div>



		</div>




		</div>
		</div>
		</div>
		</section>
		</main>
		 <div class="container">
		  <script type="text/javascript"> (function e(){var e=document.createElement("script");e.type="text/javascript",e.async=!0, e.src="//staticw2.yotpo.com/RiL5vwxuvAE66lCEudsgI9HWzVOKXkCuZoqxkf3z/widget.js";var t=document.getElementsByTagName("script")[0]; t.parentNode.insertBefore(e,t)})(); </script>

		<div class="yotpo yotpo-main-widget"
		data-product-id="6707449397294"
		data-price="Product Price"
		data-currency="Price Currency"
		data-name="Product Title"
		data-url="The url of your product page"
		data-image-url="The product image url"> 

		</div>
		  </div>
		<script>
		function openModals1(){
		$("#rc_shipping_interval_frequency select").val("60").change();
		  $("#cartsection").show();
		  $("#SingleOptionSelector-0").val("1 Bottle").change();
		  $("#rc_shipping_interval_frequency").val("30").change();
		  $( "#cartsection" ).insertAfter( "#paymnticn" );
		  
		  /*var elmnt = document.getElementById("cartsection");
						elmnt.scrollIntoView();*/

		}
		function openModals11(){
		$("#rc_shipping_interval_frequency select").val("60").change();
		  $("#cartsection").show();
		  $("#SingleOptionSelector-0").val("1 Bottle").change();
		  $("#rc_shipping_interval_frequency").val("30").change();
		  $( "#cartsection" ).insertAfter( "#paymnticn11" );
		  
		  /*var elmnt = document.getElementById("cartsection");
						elmnt.scrollIntoView();*/

		}
		function openModals3(){

		  $("#cartsection").show();
		  $("#SingleOptionSelector-0").val("3 Bottle").change();
		  $("#rc_shipping_interval_frequency").val("60").change();
			$( "#cartsection" ).insertAfter( "#paymnticn3" );
		  /*var elmnt = document.getElementById("cartsection");
		 
						elmnt.scrollIntoView();*/

		}
		function openModals31(){

		  $("#cartsection").show();
		  $("#SingleOptionSelector-0").val("3 Bottle").change();
		  $("#rc_shipping_interval_frequency").val("60").change();
			$( "#cartsection" ).insertAfter( "#paymnticn31" );
		  /*var elmnt = document.getElementById("cartsection");
		 
						elmnt.scrollIntoView();*/

		}
		function openModals6(){

		  $("#cartsection").show();
		  $("#SingleOptionSelector-0").val("6 Bottle").change();
			$("#rc_shipping_interval_frequency").val("90").change();
			 $( "#cartsection" ).insertAfter( "#paymnticn6" );
		 /* var elmnt = document.getElementById("cartsection");
						elmnt.scrollIntoView();*/

		}
		function openModals61(){

		  $("#cartsection").show();
		  $("#SingleOptionSelector-0").val("6 Bottle").change();
			$("#rc_shipping_interval_frequency").val("90").change();
			 $( "#cartsection" ).insertAfter( "#paymnticn61" );
		 /* var elmnt = document.getElementById("cartsection");
						elmnt.scrollIntoView();*/

		}
		</script>

		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
		  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
		{{ 'css3-animate-it.js' | asset_url | script_tag }}
		<script>

		function doSomething(){

		$('#toprght').addClass("toprght");
		$('#toprghtsec').removeClass("toprght");
		$('#toprghtthird').removeClass("toprght");
		$("#myImage").attr("src","https://cdn.shopify.com/s/files/1/0013/0731/2174/files/dcs.png");

		}
		function doSomethingElse(){


		$('#toprghtsec').addClass("toprght");
		$('#toprght').removeClass("toprght");
		$('#toprghtthird').removeClass("toprght");
		$("#myImage").attr("src","https://funnels.liferenu.com/css/mengyms.png");

		}
		function doSomethingthird(){


		$('#toprghtthird').addClass("toprght");
		$('#toprghtsec').removeClass("toprght");
		$('#toprght').removeClass("toprght");
		$("#myImage").attr("src","https://funnels.liferenu.com/css/menrun.png");

		}
		</script>
		<script>

					function myFunction() {
						var elmnt = document.getElementById("offer-divnew");
						elmnt.scrollIntoView();
					}

				
		</script>
		<script>


				$(document).ready(function(){
				// Add minus icon for collapse element which is open by default
				$(".collapse.show").each(function(){
					$(this).prev(".card-header").find(".fa").addClass("fa-minus").removeClass("fa-plus");
				});
				
				// Toggle plus minus icon on show hide of collapse element
				$(".collapse").on('show.bs.collapse', function(){
					$(this).prev(".card-header").find(".fa").removeClass("fa-plus").addClass("fa-minus");
				}).on('hide.bs.collapse', function(){
					$(this).prev(".card-header").find(".fa").removeClass("fa-minus").addClass("fa-plus");
				});


				//scroll to package if url has package on load
				if (location.search.includes("packages")) {


						$('html,body').animate({
							scrollTop: $(".pkg_sec_hd").offset().top},
							'slow');
				}
			});
			</script>
