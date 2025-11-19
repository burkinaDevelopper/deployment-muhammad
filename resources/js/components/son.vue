<style>
.son  {
    position: absolute;
    left: 70px;
    top: 0;
    color:  #f2f2f2;
    -webkit-text-stroke: 1.5px rgb(0, 0, 0);
    font-size: 2.5em;
    cursor: pointer;
    transition: transform .2s;
    z-index: 1;
}
.son:hover{
    color:  #0099ff;
    text-shadow: 5px 5px 20px rgba(0, 0, 0, 0.2);
}
.son span {
    width: 100%;
}
.son span i  {
    -webkit-text-stroke: 1.5px #000;
}
/* donate */
.heart  {
    position: absolute;
    left: 120px;
    top: 0;
    color:  #f2f2f2;
    -webkit-text-stroke: 1.5px rgb(0, 0, 0);
    font-size: 2.5em;
    cursor: pointer;
    transition: transform .2s;
    z-index: 1;
}
.heart:hover{
    color:  #0099ff;
    text-shadow: 5px 5px 20px rgba(0, 0, 0, 0.2);
}
/* end donate */
/* ########## media screen ############# */

@media  screen and (max-width:280px){
    .heart , .son  {
        -webkit-text-stroke: 1px rgb(0, 0, 0,0.6);
        text-shadow: 1px 2px 3px rgba(0, 0, 0, 0.2);
        font-size: 1.1em;
    }
    .heart  {
        left: 80px;
    }
    .son  {
        left: 30px;
    }
}
/* ########## [280 - 450] ############# */   
@media  screen and (min-width:280px) and (max-width:450px){
    .heart, .son  {
        -webkit-text-stroke: 1px rgb(0, 0, 0,0.8);
        text-shadow: 2px 3px 5px rgba(0, 0, 0, 0.2);
        font-size: 1.5em;
    }
    .heart  {
        left: 90px;
    }
    .son  {
        left: 50px;
    }
}
/* ########## [450 - 500] ############# */
@media  screen and (min-width:450px) and (max-width:500px){
    .heart, .son  {
        -webkit-text-stroke: 1px rgb(0, 0, 0,0.8);
        text-shadow: 2px 3px 5px rgba(0, 0, 0, 0.2);
        font-size: 1.5em;
    }
}
/* ########## [500 - 750] ############# */
@media  screen and (min-width:500px) and (max-width:750px){
    .heart, .son  {
        -webkit-text-stroke: 1px rgb(0, 0, 0);
        text-shadow: 3px 4px 6px rgba(0, 0, 0, 0.2);
        font-size: 2em;
    }    
}
/* ########## [ 750 - 900] ############# */
@media  screen and (min-width:750px) and (max-width:900px){
    .heart, .son  {
        -webkit-text-stroke: 1px rgb(0, 0, 0);
        text-shadow: 3px 4px 6px rgba(0, 0, 0, 0.2);
        font-size: 2.5em;
    }
}

/* 251px to 500px */
@media (min-width: 251px) and (max-width: 500px) {
        .son span i  {
            -webkit-text-stroke: 1px #000;
        }
}

/* 501px to 700px */
@media (min-width: 501px) and (max-width: 700px) {
        .son span i  {
            -webkit-text-stroke: 1.3px #000;
        }
}

</style>


<template>
    <a class="heart" href="/#/donate">
        <i class="fa-solid fa-heart"></i>
    </a>
    <audio ref="play">
            <source :src="audioPath" type="audio/mpeg">
    </audio> 
    <div class="son">
        <span v-if="son" v-on:click="mut();" ><i class="fa-solid fa-volume-low"></i></span>
        <span v-else v-on:click="mut();startAudio();"><i class="fa-solid fa-volume-off"></i></span>
    </div>
</template>

<script>
export default {
    data(){
        return {
            son: false,
            audioPath: window.location.protocol + "//" + window.location.host + "/assets/effects/mouse1.wav",
        }
    },
    methods: {
        startAudio() {
            if(this.son){
                this.$refs.play.currentTime = 0;
                this.$refs.play.play();
            }
        },
        mut(){
            this.son=!this.son;
        }
    }
}

</script>