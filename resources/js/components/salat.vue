<style>
@import url('https://fonts.googleapis.com/css2?family=Ubuntu&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200..1000&display=swap');
.fi {
    font-size: 1.1em;
    border-radius: 3px;
    box-shadow: 3px 3px 6px rgba(0, 0, 0, 0.2);
}
/* ==================== salat ============================= */
.container-salat,.container-salat .salat {
    display: grid;
    align-items: center;
    justify-content: center;   
}
.container-salat {
    width: 100%;
    height: 100%;
    position: absolute;
    user-select: none;
}
.container-salat .salat div { 
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    text-align: center;
}

.container-salat .salat .font-bold { 
    padding: 0 5px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-family: "Popine", sans-serif;
    font: 900 2vw 'Nunito', sans-serif;
    color: white;
    text-align: center; 
    text-transform: uppercase;
    text-shadow: 
        0 1px 0 #ccc, 
        0 2px 0 #c9c9c9,
        0 6px 1px   rgba(0,0,0, 0.10),
        0 0px 5px   rgba(0,0,0, 0.10),
        0 1px 3px   rgba(0,0,0, 0.30),
        0 3px 5px   rgba(0,0,0, 0.20),
        0 5px 10px  rgba(0,0,0, 0.25),
        0 5px 0px rgba(0, 0, 0, 0.1);
    z-index: -1;
}
.container-salat .salat .salat_ar,
.container-salat .salat .salat_en {
  font: 900 3vw 'Nunito', sans-serif;

}
.container-salat .salat .count h3{
    width: 100%;
    height: 8rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    font-size: 3em;
    letter-spacing: 4px;
    -webkit-text-stroke: 0.9px rgb(0, 0,0);
    font-family: 'Nunito', sans-serif;
    font-weight: 900;
    word-break: break-word;
    color: rgb(255, 255, 255);
    color: #f2f2f2;
}
.ac_1  {   
    animation: ac_1 0.3s;
}
@keyframes ac_1 {
    0%,99%{
        transform: scale(1.2);
    }
    99%,100%{
        transform: scale(1);
    }
}
.ac_2 {   
    animation: ac_2 0.3s;
}
@keyframes ac_2 {
    0%,99%{
        transform: scale(1.2) rotate(6deg);
    }
    99%,100%{
        transform: scale(1) rotate(0deg);
    }
}
.ac_3 {   
    animation: ac_3 0.3s;
}
@keyframes ac_3 {
    0%,99%{
        transform: scale(1.2) rotate(-6deg);
    }
    99%,100%{
        transform: scale(1) rotate(0deg);
    }
}


/* ########## media screen ############# */
/* ########## 280 < ############# */
@media  screen and (max-width:280px){
    .container-salat .salat .font-bold {
        font-size: 8vw;
        text-shadow: 
            0 1px 0 #ccc, 
            0 0px 5px   rgba(0,0,0, 0.10),
            0 1px 3px   rgba(0,0,0, 0.30),
            0 3px 5px   rgba(0,0,0, 0.20);
    }
    .container-salat .salat .count h3{
        font-size: 1.5em;
        letter-spacing: 0.8px;
        -webkit-text-stroke: 0.5px rgb(0, 0, 0);
    }
}
/* ########## [280 - 400] ############# */   
@media  screen and (min-width:280px) and (max-width:400px){
    .container-salat .salat .font-bold {
        font-size: 6vw;
        text-shadow: 
            0 1px 0 #ccc, 
            0 0px 5px   rgba(0,0,0, 0.10),
            0 1px 3px   rgba(0,0,0, 0.30),
            0 3px 5px   rgba(0,0,0, 0.20);
    }
    .container-salat .salat .count h3{
        font-size: 2.5em;
        letter-spacing: 2px;
        -webkit-text-stroke: 0.7px rgb(0, 0, 0);
    }
}
/* ########## [400 - 550] ############# */
@media  screen and (min-width:400px) and (max-width:550px){
    .container-salat .salat .font-bold {
        font-size: 6vw;
        text-shadow: 
            0 1px 0 #ccc, 
            0 0px 5px   rgba(0,0,0, 0.10),
            0 1px 3px   rgba(0,0,0, 0.30),
            0 3px 5px   rgba(0,0,0, 0.20);
    }
    .container-salat .salat .count h3{
        font-size: 2.5em;
        letter-spacing: 2px;
        -webkit-text-stroke: 0.7px rgb(0, 0, 0);
    }
}
/* ########## [550 - 750] ############# */
@media  screen and (min-width:550px) and (max-width:700px){
    .container-salat .salat .font-bold {
        font-size: 5vw;
        text-shadow: 
            0 1px 0 #ccc, 
            0 0px 5px   rgba(0,0,0, 0.10),
            0 1px 3px   rgba(0,0,0, 0.30),
            0 3px 5px   rgba(0,0,0, 0.20);
    }
    .container-salat .salat .count h3{
        font-size: 3em;
        letter-spacing: 2.5px;
        -webkit-text-stroke: 0.8px rgb(0, 0, 0);
    }    
}
/* Large Devices (701px - 900px) */
@media (min-width: 701px) and (max-width: 950px) {
    .container-salat .salat .font-bold {
      font-size: 3vw;
      text-shadow: 
          0 1px 0 #ccc, 
          0 2px 0 #c9c9c9,
          0 6px 1px   rgba(0,0,0, 0.10),
          0 0px 5px   rgba(0,0,0, 0.10),
          0 1px 3px   rgba(0,0,0, 0.30),
          0 3px 5px   rgba(0,0,0, 0.20);
  }
  .container-salat .salat .salat_ar,
  .container-salat .salat .salat_en {
    font: 900 4vw 'Nunito', sans-serif;

  }
}
.note {
    position: absolute;
    top: 40px;
    left: 0;
    width: 100%;
    z-index: -1;
}
.note p {
    font-size: 10px;
    width: 100%;
    font: 800 10px 'Nunito', sans-serif;
    color: #e7e7e7;
    opacity: 0.6;
    text-align: center;
}
</style>

<template>
    <div class="note">
        <p>لنُصلِّ على رسول الله جماعةً، حتى يرفع الله الظلم عن الأرض </p>
    </div>
    <!-- ############ share ############# -->
        <shareWebSite></shareWebSite>

    <!-- ############ Son and thems ############# -->
        <son ref="son"></son>
    <!-- ############ Tasks ############# -->
        <tasks ref="Task"></tasks>
    <!-- ############ salat ############# -->
    <header class="container-salat" v-on:mousedown="newClick();">
        <div class="salat" id="salat">  
            <div class="salat_ar font-bold">
                <p>اللهم صّلِ وسَلّمْ عَلى نَبِيْنَا مُحَمد ﷺ</p>
            </div>
            <div class="count font-bold">
                <h3 :class="zigzag"  v-if="count != 0 ">{{comma(count)}}</h3>
                <h3 v-else style="font-size: 1em; font-weight: 900;">
                    1 CLICK= 1 SALAT
                </h3>
            </div>
            <div class="salat_en font-bold">
                <p>O Allah, send your peace and blessings upon our Prophet Muhammad</p>
            </div> 
        </div>
    </header>

    <!-- ############ button show ############# -->
        <showRank ref="Push"
         v-on:flags="getFlag"
          ></showRank>
    
</template>
<script>
import { useCookies } from "vue3-cookies";
import axios from "axios";
import shareWebSite from "./shareWebSite.vue";
import tasks from "./tasks.vue";
import showRank from "./showRank.vue";
import son from "./son.vue";

export default {
    components:{
        shareWebSite,tasks,showRank,son
    },
    setup() {
        const { cookies } = useCookies();
        const postData = (f,c) => {
            const data = { 
                short_name : f,
                click: c
            };

            axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            axios.post('/api/salat', data)
                .then(response => {
                    // Handle the response here
                })
                .catch(error => {
                    console.warn("Server Unavailable. Please try again later.")
                });
        };
        return { cookies , postData};
    },
    data() {
      return {
        count: "0",
        counter: 0,
        salat: 0,
        flag: null,
        zig: 0,
        zigzag:{
          ac_1:false,
          ac_2:false,
          ac_3:false
        },
        lastClickTime: 0,
        clickTimestamps: [],       // تخزين أوقات الضغطات
        maxClicksPerSecond: 10,     // الحد الأقصى للضغطات في الثانية
        securityMessage: "<h1>⚠️ متصفحك قديم وغير مدعوم! يرجى الترقية إلى إصدار أحدث</h1>",
      }
    },
    mounted() {
        
      if(this.cookies.get("count")){
        this.count = this.cookies.get("count");
      }
      setInterval(function () { this.globalsalat();}.bind(this), 10000);// 5 to 10

    //  SECURITY
    // اختبار دعم WebGL (البوتات عادةً لا تدعمه)
        const gl = document.createElement("canvas").getContext("webgl");
            if (!gl) {
                document.body.innerHTML = this.securityMessage;
            }

      const botAgents = [
        "bot", "crawl", "spider", "curl", "wget", "python", "java",
        "postman", "selenium", "puppeteer", "headless"
        ];

      const userAgent = navigator.userAgent.toLowerCase();

      if (botAgents.some(bot => userAgent.includes(bot))) {
        document.body.innerHTML = this.securityMessage;
      }

      if ( !window.fetch || !window.Promise || !window.Symbol) {
        document.body.innerHTML = this.securityMessage;
      }
    },
    methods: {
        newClick(){
            this.reference();
            this.add();
        },
        reference(){
            this.$refs.son.startAudio();
            this.$refs.Push.push();
            this.$refs.Task.tasks();
        },
        add(){
            this.zig = Math.floor(Math.random()*10);
            if(this.zig%3==0){
            (this.zigzag).ac_3 = true
            setTimeout(function () { (this.zigzag).ac_3 = false; }.bind(this), 300)
            }else if(this.zig%2==0){
            (this.zigzag).ac_2 = true
            setTimeout(function () { (this.zigzag).ac_2 = false; }.bind(this), 300)
            }else{
            (this.zigzag).ac_1 = true
            setTimeout(function () { (this.zigzag).ac_1 = false; }.bind(this), 300)
            }
            this.count = this.comma(this.nocomma(this.count)+1);
            this.counter++;
            this.checkClick();
            this.cookies.set("count", this.count,"1y");
        },
        globalsalat(){
            if(this.counter < 100 && this.counter >= 1){
                this.postData(this.flag,this.counter);
                this.counter = 0;
            }
            
        },
        comma(x){
            return x.toLocaleString("en");
        },
        nocomma(x){
            return parseInt(x.replace(/,/g, ""));
            // return parseInt(x.split(",").join(""));
        },
        getFlag(value){
            this.flag = value;
        },
        checkClick() {

            const now = Date.now();

            // التحقق من الضغطات السريعة (أقل من 300ms بين ضغطتين)
            // if (this.lastClickTime && now - this.lastClickTime < 300) {
            //     if(this.counter > 2){
            //         this.counter = this.counter - 3;
            //     }else {
            //         this.counter = 0;
            //     }
            //     this.clickTimestamps = [];
            // }
            
            //  إزالة الضغطات الأقدم من ثانية واحدة
            this.clickTimestamps = this.clickTimestamps.filter(ts => now - ts < 1000);
            if (this.clickTimestamps.length >= this.maxClicksPerSecond) {
                this.counter = 0; // remove all clicks
                // if(this.counter > 3){
                //     this.counter = this.counter - 4;
                // }else {
                //     this.counter = 0;
                // }
                this.clickTimestamps = [];
            }

            // تسجيل الضغطة الجديدة
            this.clickTimestamps.push(now);
            // this.lastClickTime = now;
        },
        
    }
}


</script>