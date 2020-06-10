<style>
    #videoWrapper {
        cursor: pointer;
        position: relative;
        padding-top: 56.25%;
        height: 0;
    }
    #videoWrapper video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 97;
    }
    .videoControlButton {
        display: none;
        position: absolute;
        top: 50%;
        left: 50%;
        margin-left: -1em;
        margin-top: -1em;
        width: 2em;
        height: 2em;
        line-height: 2em;
        border: none;
        border-radius: 50%;
        font-size: 3.5em;
        background: #cc0000;
        text-align: center;
        color: #fff;
        box-shadow: 0 10px 20px rgba(0,0,0,.75);
        cursor: pointer;
        z-index: 999;
    }
    .videoImg {
        width: 100%;
        max-width: 100%;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 98;
    }
    .videoImg img {
        display: block;
        width: 100%;
        max-width: 100%;
        max-height: 100%;
    }
    #videoEndImg {
        display: none;
    }
</style>

<script type="text/javascript">

    //reset this function for basic video
    function seekTo(time){
        console.log('seekTo: '+time);
        mainVideo.currentTime = time;
    }

    let videoWrapper = document.getElementById('videoWrapper');
    let mainVideo = document.getElementById('mainVideo');
    let playButton = document.getElementById('playButton');
    let pauseButton = document.getElementById('pauseButton');
    let restartButton = document.getElementById('restartButton');
    let hideIt = document.querySelectorAll('.hideit');
    let videoStartImg = document.getElementById('videoStartImg');
    let videoEndImg = document.getElementById('videoEndImg');
    let videoAtEnd = false;

    let videoReturnTime=readCookie('<?=$cookiename?>');

    if(videoReturnTime) {
        mainVideo.currentTime = videoReturnTime;
    }

    let promise = mainVideo.play();
    if (promise !== undefined) {
        promise.then(function() {
            videoStartImg.style.display = 'none';
            console.log('played');
        }).catch(function(error) {
            // Show the button if the video is paused
            playButton.style.display = 'block';
            // play failed
            console.log(error.message);
        });
    }
    videoWrapper.addEventListener('mouseenter', function() {
        if(!videoAtEnd) {
            if (mainVideo.paused) {
                playButton.style.display = 'block';
            } else {
                pauseButton.style.display = 'block';
            }
        }
    });
    videoWrapper.addEventListener('mouseleave', function() {
        if(!mainVideo.paused) {
            pauseButton.style.display = 'none';
        }
    });
    videoWrapper.addEventListener('click', function() {
        if(!videoAtEnd) {
            if (mainVideo.paused) {
                mainVideo.play();
            } else {
                mainVideo.pause();
            }
        }
        else {
            seekTo(0);
            mainVideo.play();
        }
    });
    let buttonDropInterval = setInterval(function(){
        let videoProgress = mainVideo.currentTime;
        createCookie('<?=$cookiename?>', videoProgress, 30);
        if(videoProgress >= <?=$btndrop?>) {
            for (i = 0; i < hideIt.length; ++i) {
                hideIt[i].style.display = 'block';
            }
        }
    }, 2000);
    mainVideo.onended = function() {
        videoAtEnd = true;
        videoEndImg.style.display = 'block';
        playButton.style.display = 'none';
        pauseButton.style.display = 'none';
        restartButton.style.display = 'block';
    };
    mainVideo.onplay = function() {
        videoAtEnd = false;
        playButton.style.display = 'none';
        pauseButton.style.display = 'none';
        restartButton.style.display = 'none';
        videoStartImg.style.display = 'none';
        videoEndImg.style.display = 'none';
    };
    mainVideo.onpause = function() {
        playButton.style.display = 'block';
        pauseButton.style.display = 'none';
        restartButton.style.display = 'none';
    };
</script>