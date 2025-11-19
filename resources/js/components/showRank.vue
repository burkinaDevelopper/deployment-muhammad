<style>
.scroller {
    scrollbar-color: rgba(0, 0, 0, 0.1) transparent;
    scrollbar-width: thin;
}
/* ai generate */
.show, .rank { 
    position: absolute;   
    width: 100%;
    max-width: 800px;
    left: 50%;
    transform: translateX(-50%);
    background-color:  rgb(255, 255, 255);
    border-radius: 8px 8px 0 0;
    z-index: 1;
}
.show {
    height: 40px;
    bottom: 0.5px;
    display: flex;
    justify-content: space-between;
    padding: 10px;
    font-family: 'Nunito' , sans-serif;
    font-size: 1rem;
    /* border-bottom: 1px solid rgb(77, 10, 183); */
    border: none;
    cursor: pointer;
    visibility: visible;
    /* overflow: hidden; */
}
.show .mycountry .total {
    color: #1a1a1a;
    font-weight: 700; 
}
.Show {
    visibility: hidden;
}
.show div {
    display: flex;
    gap: 7px;
    letter-spacing: 0.5px;
}
.show div span .fa-earth-africa {
    color: #33adff;
}
.show .up .chevron i{
    color: rgb(0, 0, 0,0.6);
    font-size: 0.8em;
    transition: transform 0.3s ease;
}
.show:hover .up .chevron{
    transition: 1s ease;
    animation: chevron 1s ease-out;
}
@keyframes chevron {
    0%{
        transform: translateY(0px);
    }
    50%{
        transform: translateY(-7px);
    }
    100%{
        transform: translateY(0px);
    }
}
.show .mycountry {
    overflow: hidden;
    width: auto;
    padding: 0 5px;
}
.show .mycountry .load_native{
    color: rgb(0, 0, 0,0.4);
}
.show .mycountry .p1 { animation: p1 0.2s;}
@keyframes p1 {
    0%,99%{
        transform: scale(1.13);
    }
    99%,100%{
        transform: scale(1);
    }
}
.show .mycountry .p2 { animation: p2 0.2s;}
@keyframes p2 {
    0%,99%{
        transform: scale(1.15);
    }
    99%,100%{
        transform: scale(1);
    }
}
.show .native_country {
    position: absolute;
    bottom: 40px;
    right: 5px;
    width: 100%;
    max-width: 300px;
    height: 90vh;
    background: #f8f8f8;
    border: 0.5px solid #000000;
    border-radius: 5px 5px 0 0;
    flex-direction: column;
    padding: 10px;
    font-family: 'Poppins', sans-serif;
    font-weight: 400;
    font-size: 16px;
    transition: 2s;
}
.show .native_country .data {
    height: 100%;
    width: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.show .native_country .native-close {
    width: 100%;
    display: flex;
    justify-content: space-between;
    color: #777;
    font-size: 14px;
    border-bottom: 0.5px solid #777;
    padding-bottom: 5px;
}
.show .native_country .data ul {
    width: 100%;
    height: 100%;
    color: #333;
    overflow-y: scroll;
    padding: 0;
}
.show .native_country .data ul li {
    line-height: 30px;
    list-style-type: none;

}
/* ==================== respons show ==================== */
@media  screen and (max-width:280px){
    .show {
        height: 30px;
        padding: 8px 5px;
        font-size: 0.5em;
        letter-spacing: 0;
    }
    .show div {
        gap: 3px;
        font-weight: 500;
    }
    .rank .bar{
        font-size: 0.8em;
        height: 60px;
    }
    .rank .all-country{
        height: calc(100% - 40px);
        font-size: 0.7rem;
    }
    .rank .all-country .contry {
        gap: 6px;
        letter-spacing: 0;
    }
    .rank .all-country .contry .total {
        right: 6px;
    }
}
/* ########## [280 - 450] ############# */   
@media  screen and (min-width:280px) and (max-width:450px){
    .show {
        height: 40px;
        padding: 8px 5px;
        font-size: 0.9em;
        letter-spacing: 0;
        border-radius: 5px 5px 0 0;
    }
    .show div {
        gap: 3px;
    }
    .rank .bar{
        font-size: 1em;
        height: 60px;
    }
    .rank .all-country{
        height: calc(100% - 60px);
        font-size: 0.9rem;
    }
    .rank .all-country .contry {
        gap: 8px;
        letter-spacing: 0;
    }
    .rank .all-country .contry .total {
        right: 8px;
    }
}
/* ########## [450 - 500] ############# */
@media  screen and (min-width:450px) and (max-width:500px){
    .show {
        padding: 10px 5px;
        font-size: 0.9em;
        letter-spacing: 0;
        border-radius: 5px 5px 0 0;
    }
    .show div {
        gap: 4px;
    }
}
/* ########## [500 - 750] ############# */
@media  screen and (min-width:500px) and (max-width:750px){
    .show div {
        gap: 5px;
    }   
}

/* ==================== NATIVE COUNTRY DROPDOWN ==================== */
.native_country {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 20px;
  box-sizing: border-box;
}

.native_country .data {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1), 0 8px 16px rgba(0, 0, 0, 0.05);
  width: 100%;
  max-width: 500px;
  height: 80vh;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  position: relative;
}

.native-close {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 24px;
  background: linear-gradient(0deg, rgb(147, 89, 251), rgb(77, 10, 183));
  color: #fff;
  font-weight: 600;
  font-size: 18px;
  position: sticky;
  top: 0;
  z-index: 10;
}

.native-close .native {
  font-size: 20px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.native-close .close {
  cursor: pointer;
  padding: 8px;
  border-radius: 50%;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
}

.native-close .close:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: scale(1.1);
}

.native-close .close i {
  font-size: 16px;
}

.datalist {
  list-style: none;
  margin: 0;
  padding: 0;
  flex: 1;
  overflow-y: auto;
  padding: 8px;
}

.datalist::-webkit-scrollbar {
  width: 6px;
}

.datalist::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 3px;
}

.datalist::-webkit-scrollbar-thumb {
  background: #667eea;
  border-radius: 3px;
}

.datalist::-webkit-scrollbar-thumb:hover {
  background: #764ba2;
}

.datalist li {
  display: flex;
  align-items: center;
  padding: 16px 20px;
  margin: 4px 8px;
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.2s ease;
  font-size: 16px;
  font-weight: 500;
  color: #222;
  position: relative;
  overflow: hidden;
}

.datalist li:hover {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.datalist li:active {
  transform: translateY(0);
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
}

.datalist li span[class*="fi"] {
  width: 24px;
  height: 18px;
  border-radius: 3px;
  overflow: hidden;
  display: inline-block;
  margin-right: 12px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  flex-shrink: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
  .native_country {
    padding: 10px;
  }
  
  .native_country .data {
    max-width: 100%;
    height: 85vh;
  }
  
  .native-close {
    padding: 20px;
  }
  
  .native-close .native {
    font-size: 18px;
  }
  
  .datalist li {
    padding: 14px 16px;
    margin: 3px 4px;
    font-size: 15px;
  }
}

@media (max-width: 480px) {
  .native_country {
    padding: 5px;
  }
  
  .native_country .data {
    height: 90vh;
    border-radius: 12px;
  }
  
  .native-close {
    padding: 16px;
  }
  
  .native-close .native {
    font-size: 16px;
  }
  
  .datalist li {
    padding: 12px 14px;
    font-size: 14px;
  }
  
  .datalist li span[class*="fi"] {
    width: 20px;
    height: 15px;
    margin-right: 10px;
  }
}

/* Animation for modal entrance */
@keyframes fadeInScale {
  from {
    opacity: 0;
    transform: scale(0.9);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.native_country .data {
  animation: fadeInScale 0.3s ease-out;
}

/* Focus styles for accessibility */
.datalist li:focus {
  outline: 2px solid #667eea;
  outline-offset: 2px;
}

.native-close .close:focus {
  outline: 2px solid rgba(255, 255, 255, 0.5);
  outline-offset: 2px;}

/* ==================== RANK SECTION ==================== */
        .rank {
            position: absolute;   
            width: 100%;
            max-width: 800px;
            left: 50%;
            transform: translateX(-50%);
            background-color:  rgb(255, 255, 255);
            border-radius: 8px 8px 0 0;
            z-index: 1;
            height: 90vh;
            bottom: 0;
            padding-bottom: 10px;
            transform: translate(-50%,120%);
            box-shadow: 5px 5px 20px rgb(0, 0, 0,0.2);
            border: 1px solid rgba(0, 0, 0, 0.2);
            visibility: hidden;
            overflow: hidden;
            transition: all 0.5s;
        }

        .Rank {
            transform: translate(-50%);
            visibility: visible;  
        }

        .bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(0deg, rgb(147, 89, 251), rgb(77, 10, 183));
            color: white;
            height: 10vh;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1001;
            cursor: pointer;
        }

        .arrow {
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 10px;
            border-radius: 10px;
        }

        .arrow:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.1);
        }

        .ranking {
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            flex: 1;
        }

        .times {
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 10px;
            border-radius: 10px;
        }

        .times:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(90deg);
        }
        /* all count */
        .all-country {
            flex: 1;
            height: calc(80vh);
            overflow: hidden;
            overflow-y: auto;
            padding: 20px;
            margin-top: 60px;

        }

        .all-country::-webkit-scrollbar {
            width: 8px;
        }

        .all-country::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .all-country::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 4px;
        }

        .main {
            max-width: 1200px;
            margin: 0 auto;
        }

        .loaded {
            text-align: center;
            padding: 60px 20px;
            font-size: 3rem;
            color: #667eea;
            animation: spin 1s linear infinite;
        }

        .contry {
            background: white;
            margin-bottom: 15px;
            padding: 20px 25px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .contry .number{
            color: #333;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .contry:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border-left-color: #667eea;
        }

        .contry .flag {
            font-size: 2.5rem;
            min-width: 40px;
        }

        .contry .name {
            flex: 1;
            font-size: 1.2rem;
            font-weight: 500;
            color: #333;
        }

        .contry .name.font {
            font-weight: 700;
            color: #667eea;
        }

        .contry .total{
            text-align: right;
            color: #333;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .df-fwn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.9rem;
            display: inline-block;
            margin-right: 10px;
        }

        .persecond {
            font-size: 0.6rem;
        }

/* ==================== FOOTER ==================== */
        .footer {
            margin-top: 40px;
            padding: 40px 0 0 0;
            background: white;
            border-radius: 20px;
            box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.08);
        }

        .SPS {
            text-align: center;
            padding: 20px;
            /* background: linear-gradient(0deg, rgb(147, 89, 251), rgb(77, 10, 183)); */
            color:  rgb(77, 10, 183);
            border-radius: 15px;
            margin: 0 20px 30px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        /* donate */
            .donate {
            max-width: 500px;
            margin: 0 auto;
            margin-bottom: 20px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }

        .donate span {
            display: block;
            margin-bottom: 16px;
            font-size: 14px;
            line-height: 1.5;
            color: #64748b;
            font-weight: 400;
        }

        .donate span:last-child {
            margin-bottom: 0;
        }

        .donate b {
            color: #1e293b;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 4px 8px;
            margin-left: 8px;
            border-radius: 6px;
            background: transparent;
            position: relative;
        }

        .donate b:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }

        .donate b:active {
            background-color: #e2e8f0;
            transform: translateY(1px);
        }

        .donate b::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 6px;
            transition: box-shadow 0.2s ease;
        }

        .donate b:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Copy feedback animation */
        .copied {
            background-color: #dcfce7 !important;
            color: #166534 !important;
        }

        /* Responsive design */
        @media (max-width: 640px) {
            .donate {
                padding: 24px;
                margin: 0 16px;
            }
            
            .donate span {
                font-size: 13px;
                margin-bottom: 14px;
            }
            
            .donate b {
                font-size: 14px;
                word-break: break-all;
            }
        }

        /* Label styling for better alignment */
        .label {
            display: inline-block;
            min-width: 120px;
            font-family: 'SF Mono', Monaco, 'Cascadia Code', 'Roboto Mono', Consolas, 'Courier New', monospace;
            font-size: 13px;
            letter-spacing: 0.025em;
        }

        @media (max-width: 480px) {
            .label {
                min-width: 100px;
                font-size: 12px;
            }
        }
/* ==================== buttton of donate ==================== */
        .b_donate-button {
            background-color: rgb(77, 10, 183);
            color: #fff;
            width: 100%;
            padding: 15px 20px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;
            text-decoration: none;
        }
        
        .b_donate-button:hover {
            background-color: rgb(57, 7, 143);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(77, 10, 183, 0.3);
        }
        
        .b_donate-button:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(77, 10, 183, 0.2);
        }
        
        .b_container {
                height: auto;
                margin: 50px;
                display: flex;
                justify-content: center;
                align-items: center;
                overflow: hidden;
        }
/* cookkies footer */
        .contact-us {
            width: 100%;
            height: auto;
            background-color: #444;
            color: #fff;
            padding: 40px 20px;
            font-size: 16px;
            line-height: 1.6;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            align-items: start;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-item:hover {
            color: #888;
        }

        .contact-item i {
            width: 20px;
            text-align: center;
            color: #888;
        }

        .social-section {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .social-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .social-link:hover {
            color: #888;
        }

        .social-link i {
            width: 20px;
            text-align: center;
            color: #888;
            font-size: 18px;
        }

        .footer-bottom {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #888;
            display: flex;
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }

        .footer-bottom small {
            color: #888;
            font-size: 14px;
        }

        .copyright {
            color: #fff;
            font-weight: 500;
        }

        /* Mobile Styles */
        @media (max-width: 768px) {
            .contact-us {
                font-size: 12px;
                padding: 30px 15px;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .contact-item,
            .social-link {
                gap: 10px;
            }

            .contact-item i,
            .social-link i {
                width: 18px;
                font-size: 14px;
            }

            .social-link i {
                font-size: 16px;
            }

            .footer-bottom {
                margin-top: 20px;
                padding-top: 15px;
            }

            .footer-bottom small {
                font-size: 12px;
            }
        }

/* end cookkies footer */



        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 768px) {

            .ranking {
                font-size: 1.4rem;
            }
             .times , .arrow{
                font-size: 1rem;
            }

            .all-country {
                padding: 15px;
            }

            .contry {
                padding: 15px 20px;
                gap: 15px;
            }

            .contry .flag {
                font-size: 2rem;
            }

            .contry .name {
                font-size: 1.1rem;
            }

            .contry .total {
                font-size: 1rem;
            }

            
        }

        @media (max-width: 480px) {
        
            .contry {
                padding: 12px 15px;
                gap: 12px;
            }

            .contry .flag {
                font-size: 1rem;
            }

            .contry .name {
                font-size: 0.9rem;
            }

            .contry .total {
                font-size: 0.9rem;
            }

            .df-fwn {
                font-size: 0.9rem;
                padding: 3px 8px;
            }
            .ranking {
                font-size: 1rem;
            }
             .times  , .arrow {
                font-size: 0.8rem;
            }
        }

/* ==================== ADDITIONAL ENHANCEMENTS ==================== */
        .scroller {
            scroll-behavior: smooth;
        }

        /* Add subtle animations for better UX */
        .contry:nth-child(odd) {
            animation: slideInLeft 0.5s ease forwards;
        }

        .contry:nth-child(even) {
            animation: slideInRight 0.5s ease forwards;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Improve focus states for accessibility */
        .flag:focus,
        .arrow:focus,
        .times:focus,
        .up:focus {
            outline: 2px solid #ffd700;
            outline-offset: 2px;
        }

        /* Add loading state improvements */
        .loaded i {
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
/* end ai generate */
.Show {
    visibility: hidden;
}
.Rank{
    transform: translate(-50%);
    visibility: visible;  
}



</style>

<template>
    <!-- ############ button change countries ############# -->
    <div class="native_country" v-if="this.ToggleNative">
        <div class="data">
            <div class="native-close" v-on:mousedown="toggleNative();">
                <span class="native">Native&nbsp;Country</span>
                <span class="close"><i class="fas fa-times"></i></span>
            </div>
            <ul id="countries" class="datalist">
                <li v-for="(country, short_name_x,index) in countries"
                    :key="index" @click="changeCountry(short_name_x);toggleNative();">
                    <span :class="`fi fi-${short_name_x}`">
                    </span>&nbsp;{{country.name}}
                </li>
            </ul>
        </div>
    </div>
    <!-- ############ button show ############# -->
    <div :class="{ 'Show' : Show }" class="show"
         v-on:mousedown.self="Onshow();"
         > 
        <div class="globe">
            <span><i class="fa-solid fa-earth-africa"></i></span>
                <span v-if="globe == '...'">{{comma(globe)}}</span>
                <span v-else>
                        <vue3-autocounter
                            :startAmount= startGlobe
                            :endAmount= endGlobe
                            :duration=duration(startGlobe,endGlobe)
                            separator=','
                            :autoinit='true'
                            @finished=''/>
                </span>  
        </div>
        <div class="up" v-on:mousedown="Onshow();">
            <i class="fa-solid fa-angles-up"></i>
        </div>
        <div class="mycountry" @click="toggleNative();">
            <span class="load_native"  v-if="this.load_native"><i class="fas fa-circle-notch fa-spin"></i></span>
            <span class="flag" v-on:mousedown.self="toggleNative();">
                <span :class="`fi fi-${flag}`"></span>
            </span>
            <span :class="pushnumber" class="total">{{comma(total)}}</span>
        </div>
    </div>
    <!-- ############ table rank ############# -->
    <div :class="{ 'Rank' : Show}" class="rank" >  
        <div class="bar" v-on:mousedown.self="Onrank();"> 
           <span @click="scrollTo();" class="arrow"><i class="fa-solid fa-arrow-down-wide-short"></i></span>
            <span class="ranking" v-on:mousedown="Onrank();">Leaderboard - المتصدرين</span>
            <span class="times" v-on:mousedown="Onrank();"><i class="fas fa-times"></i></span>
        </div>
        <div class="all-country scroller">
        <!-- ----------------------- country model ---------------------------- -->
            <div class="main">
                <div v-if="ranks == ''" class="loaded">
                    <i class="fas fa-circle-notch fa-spin"></i>
                </div>
                <div v-else class="contry" v-for="(salat, short_name,i) in ranks" :key="short_name">
                    <span class="number">
                        {{ i + 1 }}
                    </span>
                    <span class="flag">
                        <span :class="`fi fi-${short_name}`"></span>
                    </span>
                    <span class="name" :class="{ font : short_name === this.flag}">
                        {{countries[short_name].name}}
                    </span>
                    <span class="total">
                        <!-- new salat -->
                        <b class="df-fwn" v-if="(countries[short_name].newvalue -countries[short_name].oldvalue) > 0">
                            {{format(countries[short_name].newvalue-countries[short_name].oldvalue)}}
                            <span class="persecond">&nbsp;SPS</span>
                        </b>&nbsp;
                        <vue3-autocounter
                                    :startAmount= countries[short_name].oldvalue
                                    :endAmount= countries[short_name].newvalue
                                    :duration= duration(countries[short_name].oldvalue,countries[short_name].newvalue)
                                    separator= ','
                                    :autoinit= 'true'
                                    @finished= ''/>
                    </span> 
                </div>
            </div>
            
            <div class="footer" ref="footer">
                <div class="SPS"><span>SPS : Salat Per Second</span></div>
                <div class="b_container">
                    <a class="b_donate-button" href="/#/donate" style="text-decoration: none;">
                        دعم المحتوى
                    </a>
                </div>
<!-- Professional Footer -->
                <footer class="contact-us">
                    <div class="footer-container">
                        <div class="contact-info">
                            <h3 style="color: #fff; margin-bottom: 10px; font-size: 18px;">Contact Information</h3>
                            
                            <a href="tel:+212772101723" class="contact-item">
                                <i class="fas fa-phone"></i>
                                <span>+212 7 72 10 17 23</span>
                            </a>

                            <a href="mailto:hamzalaarabi.98@gmail.com" class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <span>hamzalaarabi.98@gmail.com</span>
                            </a>
                        </div>

                        <div class="social-section">
                            <h3 style="color: #fff; margin-bottom: 10px; font-size: 18px;">Follow Us</h3>
                            
                            <a href="https://www.facebook.com/share/1JMXx2eN6N/" class="social-link" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-facebook-f"></i>
                                <span>GlobalSalat</span>
                            </a>
                            <a href="https://whatsapp.com/channel/0029VbAY9gfGU3BLlQtZLN3O" class="social-link" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-whatsapp"></i>
                                <span>WhatsApp Channel</span>
                            </a>            
                        </div>
                    </div>

                    <div class="footer-bottom">
                        <small>
                            <i class="fas fa-cookie-bite" style="margin-right: 5px;"></i>
                            We use cookies to save the counter.
                        </small>
                        
                        <div class="copyright">
                            <small>© 2025 GlobalSalat, All rights reserved.</small>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
</template>

<script>
import { useCookies } from "vue3-cookies";
import axios from "axios";

export default {
    emits: ["flags"],
    setup() {
        const { cookies } = useCookies();
        return { cookies };
    },
    data() {
        return{
            //globe
            startGlobe: 0,
            endGlobe: 0,
            globe: "...",
            updateRankGlobe: 0,
            maxUpdateRankGlobe: 2,
            //my country
            flag: "..",
            total: "...",
            pushnumber: {
                p1: true,
                p2: false
            },
            Show: false,
            ToggleNative: false,
            load_native: false,
            wall: "linear-gradient(0deg, rgb(147, 89, 251), rgb(77, 10, 183))",
            //ranks
            ranks: "",
            updateRank: false,
            countries:{
                af: {oldvalue: 0,newvalue: 0,name: "Afghanistan"},
                ax: {oldvalue: 0,newvalue: 0,name: "Aland Islands"},
                al: {oldvalue: 0,newvalue: 0,name: "Albania"},
                dz: {oldvalue: 0,newvalue: 0,name: "Algeria"},
                as: {oldvalue: 0,newvalue: 0,name: "American Samoa"},
                ad: {oldvalue: 0,newvalue: 0,name: "Andorra"},
                ao: {oldvalue: 0,newvalue: 0,name: "Angola"},
                ai: {oldvalue: 0,newvalue: 0,name: "Anguilla"},
                aq: {oldvalue: 0,newvalue: 0,name: "Antarctica"},
                ag: {oldvalue: 0,newvalue: 0,name: "Antigua And Barbuda"},
                ar: {oldvalue: 0,newvalue: 0,name: "Argentina"},
                am: {oldvalue: 0,newvalue: 0,name: "Armenia"},
                aw: {oldvalue: 0,newvalue: 0,name: "Aruba"},
                au: {oldvalue: 0,newvalue: 0,name: "Australia"},
                at: {oldvalue: 0,newvalue: 0,name: "Austria"},
                az: {oldvalue: 0,newvalue: 0,name: "Azerbaijan"},
                bs: {oldvalue: 0,newvalue: 0,name: "Bahamas "},
                bh: {oldvalue: 0,newvalue: 0,name: "Bahrain"},
                bd: {oldvalue: 0,newvalue: 0,name: "Bangladesh"},
                bb: {oldvalue: 0,newvalue: 0,name: "Barbados"},
                by: {oldvalue: 0,newvalue: 0,name: "Belarus"},
                be: {oldvalue: 0,newvalue: 0,name: "Belgium"},
                bz: {oldvalue: 0,newvalue: 0,name: "Belize"},
                bj: {oldvalue: 0,newvalue: 0,name: "Benin"},
                bm: {oldvalue: 0,newvalue: 0,name: "Bermuda"},
                bt: {oldvalue: 0,newvalue: 0,name: "Bhutan"},
                bo: {oldvalue: 0,newvalue: 0,name: "Bolivia"},
                bq: {oldvalue: 0,newvalue: 0,name: "Bonaire"},
                ba: {oldvalue: 0,newvalue: 0,name: "Bosnia"},
                bw: {oldvalue: 0,newvalue: 0,name: "Botswana"},
                bv: {oldvalue: 0,newvalue: 0,name: "Bouvet Island"},
                br: {oldvalue: 0,newvalue: 0,name: "Brazil"},
                io: {oldvalue: 0,newvalue: 0,name: "British Indian"},
                bn: {oldvalue: 0,newvalue: 0,name: "Brunei"},
                bg: {oldvalue: 0,newvalue: 0,name: "Bulgaria"},
                bf: {oldvalue: 0,newvalue: 0,name: "Burkina Faso"},
                bi: {oldvalue: 0,newvalue: 0,name: "Burundi"},
                kh: {oldvalue: 0,newvalue: 0,name: "Cambodia"},
                cm: {oldvalue: 0,newvalue: 0,name: "Cameroon"},
                ca: {oldvalue: 0,newvalue: 0,name: "Canada"},
                cv: {oldvalue: 0,newvalue: 0,name: "Cape Verde"},
                ky: {oldvalue: 0,newvalue: 0,name: "Cayman Islands"},
                cf: {oldvalue: 0,newvalue: 0,name: "Central African"},
                td: {oldvalue: 0,newvalue: 0,name: "Chad"},
                cl: {oldvalue: 0,newvalue: 0,name: "Chile"},
                cn: {oldvalue: 0,newvalue: 0,name: "China"},
                cx: {oldvalue: 0,newvalue: 0,name: "Christmas Island"},
                cc: {oldvalue: 0,newvalue: 0,name: "Cocos"},
                co: {oldvalue: 0,newvalue: 0,name: "Colombia"},
                km: {oldvalue: 0,newvalue: 0,name: "Comoros"},
                cd: {oldvalue: 0,newvalue: 0,name: "Congo"},
                ck: {oldvalue: 0,newvalue: 0,name: "Cook Islands"},
                cr: {oldvalue: 0,newvalue: 0,name: "Costa Rica"},
                ci: {oldvalue: 0,newvalue: 0,name: "Cote D'Ivoire"},
                hr: {oldvalue: 0,newvalue: 0,name: "Croatia"},
                cu: {oldvalue: 0,newvalue: 0,name: "Cuba"},
                cw: {oldvalue: 0,newvalue: 0,name: "Curaçao"},
                cy: {oldvalue: 0,newvalue: 0,name: "Cyprus"},
                cz: {oldvalue: 0,newvalue: 0,name: "Czech Republic"},
                dk: {oldvalue: 0,newvalue: 0,name: "Denmark"},
                dj: {oldvalue: 0,newvalue: 0,name: "Djibouti"},
                dm: {oldvalue: 0,newvalue: 0,name: "Dominica"},
                do: {oldvalue: 0,newvalue: 0,name: "Dominican Republic"},
                ec: {oldvalue: 0,newvalue: 0,name: "Ecuador"},
                eg: {oldvalue: 0,newvalue: 0,name: "Egypt"},
                sv: {oldvalue: 0,newvalue: 0,name: "El Salvador"},
                gq: {oldvalue: 0,newvalue: 0,name: "Equatorial Guinea"},
                er: {oldvalue: 0,newvalue: 0,name: "Eritrea"},
                ee: {oldvalue: 0,newvalue: 0,name: "Estonia"},
                et: {oldvalue: 0,newvalue: 0,name: "Ethiopia"},
                fk: {oldvalue: 0,newvalue: 0,name: "Falkland Islands"},
                fo: {oldvalue: 0,newvalue: 0,name: "Faroe Islands"},
                fj: {oldvalue: 0,newvalue: 0,name: "Fiji Islands"},
                fi: {oldvalue: 0,newvalue: 0,name: "Finland"},
                fr: {oldvalue: 0,newvalue: 0,name: "France"},
                ga: {oldvalue: 0,newvalue: 0,name: "Gabon"},
                gm: {oldvalue: 0,newvalue: 0,name: "Gambia"},
                ge: {oldvalue: 0,newvalue: 0,name: "Georgia"},
                de: {oldvalue: 0,newvalue: 0,name: "Germany"},
                gh: {oldvalue: 0,newvalue: 0,name: "Ghana"},
                gi: {oldvalue: 0,newvalue: 0,name: "Gibraltar"},
                gr: {oldvalue: 0,newvalue: 0,name: "Greece"},
                gl: {oldvalue: 0,newvalue: 0,name: "Greenland"},
                gd: {oldvalue: 0,newvalue: 0,name: "Grenada"},
                gp: {oldvalue: 0,newvalue: 0,name: "Guadeloupe"},
                gu: {oldvalue: 0,newvalue: 0,name: "Guam"},
                gt: {oldvalue: 0,newvalue: 0,name: "Guatemala"},
                gg: {oldvalue: 0,newvalue: 0,name: "Guernsey Alderney"},
                gf: {oldvalue: 0,newvalue: 0,name: "Guiana"},
                gn: {oldvalue: 0,newvalue: 0,name: "Guinea"},
                gw: {oldvalue: 0,newvalue: 0,name: "Guinea-Bissau"},
                gy: {oldvalue: 0,newvalue: 0,name: "Guyana"},
                ht: {oldvalue: 0,newvalue: 0,name: "Haiti"},
                hm: {oldvalue: 0,newvalue: 0,name: "Heard Mc-Islands"},
                hn: {oldvalue: 0,newvalue: 0,name: "Honduras"},
                hk: {oldvalue: 0,newvalue: 0,name: "Hong Kong"},
                hu: {oldvalue: 0,newvalue: 0,name: "Hungary"},
                is: {oldvalue: 0,newvalue: 0,name: "Iceland"},
                in: {oldvalue: 0,newvalue: 0,name: "India"},
                id: {oldvalue: 0,newvalue: 0,name: "Indonesia"},
                ir: {oldvalue: 0,newvalue: 0,name: "Iran"},
                iq: {oldvalue: 0,newvalue: 0,name: "Iraq"},
                ie: {oldvalue: 0,newvalue: 0,name: "Ireland"},
                im: {oldvalue: 0,newvalue: 0,name: "Isle of Man"},
                il: {oldvalue: 0,newvalue: 0,name: "Palestinian"},
                it: {oldvalue: 0,newvalue: 0,name: "Italy"},
                jm: {oldvalue: 0,newvalue: 0,name: "Jamaica"},
                jp: {oldvalue: 0,newvalue: 0,name: "Japan"},
                je: {oldvalue: 0,newvalue: 0,name: "Jersey"},
                jo: {oldvalue: 0,newvalue: 0,name: "Jordan"},
                kz: {oldvalue: 0,newvalue: 0,name: "Kazakhstan"},
                ke: {oldvalue: 0,newvalue: 0,name: "Kenya"},
                ki: {oldvalue: 0,newvalue: 0,name: "Kiribati"},
                kp: {oldvalue: 0,newvalue: 0,name: "Korea North"},
                kr: {oldvalue: 0,newvalue: 0,name: "Korea South"},
                kw: {oldvalue: 0,newvalue: 0,name: "Kuwait"},
                kg: {oldvalue: 0,newvalue: 0,name: "Kyrgyzstan"},
                la: {oldvalue: 0,newvalue: 0,name: "Lao"},
                lv: {oldvalue: 0,newvalue: 0,name: "Latvia"},
                lb: {oldvalue: 0,newvalue: 0,name: "Lebanon"},
                ls: {oldvalue: 0,newvalue: 0,name: "Lesotho"},
                lr: {oldvalue: 0,newvalue: 0,name: "Liberia"},
                ly: {oldvalue: 0,newvalue: 0,name: "Libya"},
                li: {oldvalue: 0,newvalue: 0,name: "Liechtenstein"},
                lt: {oldvalue: 0,newvalue: 0,name: "Lithuania"},
                lu: {oldvalue: 0,newvalue: 0,name: "Luxembourg"},
                mo: {oldvalue: 0,newvalue: 0,name: "Macau"},
                mk: {oldvalue: 0,newvalue: 0,name: "Macedonia"},
                mg: {oldvalue: 0,newvalue: 0,name: "Madagascar"},
                mw: {oldvalue: 0,newvalue: 0,name: "Malawi"},
                my: {oldvalue: 0,newvalue: 0,name: "Malaysia"},
                mv: {oldvalue: 0,newvalue: 0,name: "Maldives"},
                ml: {oldvalue: 0,newvalue: 0,name: "Mali"},
                mt: {oldvalue: 0,newvalue: 0,name: "Malta"},
                mh: {oldvalue: 0,newvalue: 0,name: "Marshall Islands"},
                mq: {oldvalue: 0,newvalue: 0,name: "Martinique"},
                mr: {oldvalue: 0,newvalue: 0,name: "Mauritania"},
                mu: {oldvalue: 0,newvalue: 0,name: "Mauritius"},
                yt: {oldvalue: 0,newvalue: 0,name: "Mayotte"},
                mx: {oldvalue: 0,newvalue: 0,name: "Mexico"},
                fm: {oldvalue: 0,newvalue: 0,name: "Micronesia"},
                md: {oldvalue: 0,newvalue: 0,name: "Moldova"},
                mc: {oldvalue: 0,newvalue: 0,name: "Monaco"},
                mn: {oldvalue: 0,newvalue: 0,name: "Mongolia"},
                me: {oldvalue: 0,newvalue: 0,name: "Montenegro"},
                ms: {oldvalue: 0,newvalue: 0,name: "Montserrat"},
                ma: {oldvalue: 0,newvalue: 0,name: "Morocco"},
                mz: {oldvalue: 0,newvalue: 0,name: "Mozambique"},
                mm: {oldvalue: 0,newvalue: 0,name: "Myanmar"},
                na: {oldvalue: 0,newvalue: 0,name: "Namibia"},
                nr: {oldvalue: 0,newvalue: 0,name: "Nauru"},
                np: {oldvalue: 0,newvalue: 0,name: "Nepal"},
                nl: {oldvalue: 0,newvalue: 0,name: "Netherlands"},
                nc: {oldvalue: 0,newvalue: 0,name: "New Caledonia"},
                nz: {oldvalue: 0,newvalue: 0,name: "New Zealand"},
                ni: {oldvalue: 0,newvalue: 0,name: "Nicaragua"},
                ne: {oldvalue: 0,newvalue: 0,name: "Niger"},
                ng: {oldvalue: 0,newvalue: 0,name: "Nigeria"},
                nu: {oldvalue: 0,newvalue: 0,name: "Niue"},
                nf: {oldvalue: 0,newvalue: 0,name: "Norfolk Island"},
                mp: {oldvalue: 0,newvalue: 0,name: "Northern Mariana Islands"},
                no: {oldvalue: 0,newvalue: 0,name: "Norway"},
                om: {oldvalue: 0,newvalue: 0,name: "Oman"},
                pk: {oldvalue: 0,newvalue: 0,name: "Pakistan"},
                pw: {oldvalue: 0,newvalue: 0,name: "Palau"},
                ps: {oldvalue: 0,newvalue: 0,name: "Palestinian"},
                pa: {oldvalue: 0,newvalue: 0,name: "Panama"},
                pg: {oldvalue: 0,newvalue: 0,name: "Papua"},
                py: {oldvalue: 0,newvalue: 0,name: "Paraguay"},
                pe: {oldvalue: 0,newvalue: 0,name: "Peru"},
                ph: {oldvalue: 0,newvalue: 0,name: "Philippines"},
                pn: {oldvalue: 0,newvalue: 0,name: "Pitcairn Island"},
                pl: {oldvalue: 0,newvalue: 0,name: "Poland"},
                pf: {oldvalue: 0,newvalue: 0,name: "Polynesia"},
                pt: {oldvalue: 0,newvalue: 0,name: "Portugal"},
                pr: {oldvalue: 0,newvalue: 0,name: "Puerto Rico"},
                qa: {oldvalue: 0,newvalue: 0,name: "Qatar"},
                cg: {oldvalue: 0,newvalue: 0,name: "Republic Congo"},
                re: {oldvalue: 0,newvalue: 0,name: "Reunion"},
                ro: {oldvalue: 0,newvalue: 0,name: "Romania"},
                ru: {oldvalue: 0,newvalue: 0,name: "Russia"},
                rw: {oldvalue: 0,newvalue: 0,name: "Rwanda"},
                bl: {oldvalue: 0,newvalue: 0,name: "Saint Barthelemy"},
                sh: {oldvalue: 0,newvalue: 0,name: "Saint Helena"},
                lc: {oldvalue: 0,newvalue: 0,name: "Saint Lucia"},
                mf: {oldvalue: 0,newvalue: 0,name: "Saint Martin"},
                pm: {oldvalue: 0,newvalue: 0,name: "Saint Pierre-Miquelon"},
                vc: {oldvalue: 0,newvalue: 0,name: "Saint Vincent-Grenadines"},
                kn: {oldvalue: 0,newvalue: 0,name: "Saint-Kitts Nevis"},
                ws: {oldvalue: 0,newvalue: 0,name: "Samoa"},
                sm: {oldvalue: 0,newvalue: 0,name: "San Marino"},
                st: {oldvalue: 0,newvalue: 0,name: "Sao Tome"},
                sa: {oldvalue: 0,newvalue: 0,name: "Saudi Arabia"},
                sn: {oldvalue: 0,newvalue: 0,name: "Senegal"},
                rs: {oldvalue: 0,newvalue: 0,name: "Serbia"},
                sc: {oldvalue: 0,newvalue: 0,name: "Seychelles"},
                sl: {oldvalue: 0,newvalue: 0,name: "Sierra Leone"},
                sg: {oldvalue: 0,newvalue: 0,name: "Singapore"},
                sx: {oldvalue: 0,newvalue: 0,name: "Sint Maarten(DP)"},
                sk: {oldvalue: 0,newvalue: 0,name: "Slovakia"},
                si: {oldvalue: 0,newvalue: 0,name: "Slovenia"},
                sb: {oldvalue: 0,newvalue: 0,name: "Solomon Islands"},
                so: {oldvalue: 0,newvalue: 0,name: "Somalia"},
                za: {oldvalue: 0,newvalue: 0,name: "South Africa"},
                gs: {oldvalue: 0,newvalue: 0,name: "South Georgia"},
                ss: {oldvalue: 0,newvalue: 0,name: "South Sudan"},
                tf: {oldvalue: 0,newvalue: 0,name: "Southern Territories"},
                es: {oldvalue: 0,newvalue: 0,name: "Spain"},
                lk: {oldvalue: 0,newvalue: 0,name: "Sri Lanka"},
                sd: {oldvalue: 0,newvalue: 0,name: "Sudan"},
                sr: {oldvalue: 0,newvalue: 0,name: "Suriname"},
                sj: {oldvalue: 0,newvalue: 0,name: "Svalbard JMI"},
                sz: {oldvalue: 0,newvalue: 0,name: "Swaziland"},
                se: {oldvalue: 0,newvalue: 0,name: "Sweden"},
                ch: {oldvalue: 0,newvalue: 0,name: "Switzerland"},
                sy: {oldvalue: 0,newvalue: 0,name: "Syria"},
                tw: {oldvalue: 0,newvalue: 0,name: "Taiwan"},
                tj: {oldvalue: 0,newvalue: 0,name: "Tajikistan"},
                tz: {oldvalue: 0,newvalue: 0,name: "Tanzania"},
                th: {oldvalue: 0,newvalue: 0,name: "Thailand"},
                tl: {oldvalue: 0,newvalue: 0,name: "Timor Leste"},
                tg: {oldvalue: 0,newvalue: 0,name: "Togo"},
                tk: {oldvalue: 0,newvalue: 0,name: "Tokelau"},
                to: {oldvalue: 0,newvalue: 0,name: "Tonga"},
                tt: {oldvalue: 0,newvalue: 0,name: "Trinidad-Tobago"},
                tn: {oldvalue: 0,newvalue: 0,name: "Tunisia"},
                tr: {oldvalue: 0,newvalue: 0,name: "Turkey"},
                tm: {oldvalue: 0,newvalue: 0,name: "Turkmenistan"},
                tc: {oldvalue: 0,newvalue: 0,name: "Turks CI"},
                tv: {oldvalue: 0,newvalue: 0,name: "Tuvalu"},
                ug: {oldvalue: 0,newvalue: 0,name: "Uganda"},
                ua: {oldvalue: 0,newvalue: 0,name: "Ukraine"},
                ae: {oldvalue: 0,newvalue: 0,name: "United Arab Emirates"},
                gb: {oldvalue: 0,newvalue: 0,name: "United Kingdom"},
                us: {oldvalue: 0,newvalue: 0,name: "United States"},
                uy: {oldvalue: 0,newvalue: 0,name: "Uruguay"},
                um: {oldvalue: 0,newvalue: 0,name: "USMOI"},
                uz: {oldvalue: 0,newvalue: 0,name: "Uzbekistan"},
                vu: {oldvalue: 0,newvalue: 0,name: "Vanuatu"},
                va: {oldvalue: 0,newvalue: 0,name: "Vatican"},
                ve: {oldvalue: 0,newvalue: 0,name: "Venezuela"},
                vn: {oldvalue: 0,newvalue: 0,name: "Vietnam"},
                vg: {oldvalue: 0,newvalue: 0,name: "Virgin Islands"},
                vi: {oldvalue: 0,newvalue: 0,name: "Virgin Islands"},
                wf: {oldvalue: 0,newvalue: 0,name: "Wallis FI"},
                eh: {oldvalue: 0,newvalue: 0,name: "Western Sahara"},
                ye: {oldvalue: 0,newvalue: 0,name: "Yemen"},
                yu: {oldvalue: 0,newvalue: 0,name: "Yugoslavia"},
                zm: {oldvalue: 0,newvalue: 0,name: "Zambia"},
                zw: {oldvalue: 0,newvalue: 0,name: "Zimbabwe" }
            },
            infobank: false,
            
        }
    },
    created(){
        axios.
          get('/api/rank')
          .then(response => {
            const data = response.data;
            for (const short_name in data) {
                    this.countries[short_name].oldvalue = data[short_name];
                    this.countries[short_name].newvalue = data[short_name];
            }
            this.ranks = data;
          })
          .catch(error => {
                // console.warn("Server Unavailable. Please try again later.")
          })

        axios.
          get('/api/globe')
          .then(response => {
                    this.globe = response.data;
                    this.startGlobe = response.data-2;
                    this.endGlobe = response.data;
                })
          .catch(error => {
            // console.warn("Server Unavailable. Please try again later.")
            })
        if(!this.cookies.get("flag")){
            
            var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = () => {
                    if (xhttp.readyState == 4 && xhttp.status == 200) {
                        var country_code = xhttp.responseText.replace(/(\r\n|\n|\r)/gm, "").split('loc=');
                        country_code = country_code[1].split('tls=');
                        country_code = country_code[0].toLowerCase();
                        // Send the country code to the server
                        getFlag(country_code);
                    }
                };
                xhttp.open("GET", "https://www.cloudflare.com/cdn-cgi/trace", true);
                xhttp.send();

            const getFlag = (f) => {
                const data = { 
                    short_name : f,
                };

                axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                axios.post('/api/getcountry', data)
                    .then(response => {
                        this.total = response.data.click;
                        this.flag = response.data.short_name;
                        this.cookies.set("flag",response.data.short_name,"1y");
                        this.$emit('flags',response.data.short_name);
                        this.changeWall(response.data.click);
                    })
                    .catch(error => {
                        this.ToggleNative = true;
                        console.warn(error,"error short name");
                    });
                };
            
        } else {
            this.ToggleNative = false;
            this.flag = this.cookies.get("flag");
            this.$emit('flags',this.cookies.get("flag"));
            axios.
            get('/api/getNativeCountry',{ params: { flag: this.flag } })
            .then(response => {
                this.total = response.data.click;
                this.changeWall(response.data.click);
            })
            .catch(error => {
                // console.warn("Server Unavailable. Please try again later.")
            })
        }
    },
    mounted() {
       
            setInterval(function () { this.updateRanks();}.bind(this), 15000);  
            setInterval(function () { this.UpdateCountGlobe();}.bind(this), 120000);  
      
    },
    methods: {
        Onshow(){
            this.Show = !this.Show;
            this.updateRank = true;
            this.updateRankGlobe = 0;
        },
        Onrank(){
            this.Show = !this.Show;
            this.updateRank = false;
            this.updateRankGlobe = 0;
        },
        changeCountry(f) {
            this.total = "...";
            this.load_native = !this.load_native;
            axios.
            get('/api/getNativeCountry',{ params: { flag: f } })
            .then(response => {
                this.total = response.data.click;
                this.changeWall(response.data.click);
                this.load_native = !this.load_native;
            })
            this.flag = f;
            this.$emit('flags', f);
            this.cookies.set("flag",f);
        },
        push(){
        this.pushnumber.p1 = !this.pushnumber.p1;
        this.pushnumber.p2 = !this.pushnumber.p2;
        if(this.total != '...')
            this.total++;
        this.updateRankGlobe=0;
        },
        comma(x){
        return x.toLocaleString("en");
        },
        nocomma(x){
        return parseInt(x.split(",").join(""));
        },
        toggleNative(){
            this.ToggleNative = !this.ToggleNative;
        },
        duration(s,e){
            const c = e-s;
            if(c<5000)
            return 10;//10s
            else if (c<10000)//10K
            return 30;//30s
            else if (c<50000)//50K
            return 60;//1 min
            else if (c<100000)//100K
            return 120;//2 min
            else if (c<1000000)//1M
            return 240;//4 min
            else if (c<10000000)//10M
            return 480;//8 min
            else if (c<100000000)//100M
            return 960;//16 min
            else if (c<1000000000)//1B
            return 1920;//32 min
            else
            return 3840;//64min
        },
        format(r){
            const formatter = new Intl.NumberFormat('en', {
                notation: 'compact',
                compactDisplay: 'short',
                maximumFractionDigits: 1
            });
            return formatter.format(r);
        },
        UpdateCountGlobe(){
            if(this.updateRankGlobe < this.maxUpdateRankGlobe){
                this.updateRankGlobe++;
                axios.get('/api/globe')
                    .then(response => {
                        this.globe = response.data;
                        if(this.startGlobe==0)
                            this.startGlobe = response.data - 2;
                        else
                            this.startGlobe = this.endGlobe;
                        this.endGlobe = response.data;
                    }
                )
                .catch(error => {
                    // console.warn("Server Unavailable. Please try again later.")
                })
            }
        },
        updateRanks(){
            if(this.updateRank && this.updateRankGlobe < this.maxUpdateRankGlobe){
                 axios.
                get('/api/rank')
                .then(response => {
                    if(this.ranks){
                        const data = response.data;
                        for (const short_name in data) {
                                this.countries[short_name].oldvalue = this.countries[short_name].newvalue;
                                this.countries[short_name].newvalue = data[short_name];
                        }
                        this.ranks = data;
                    }
                    else{
                        const data = response.data;
                        for (const short_name in data) {
                                this.countries[short_name].oldvalue = data[short_name];
                                this.countries[short_name].newvalue = data[short_name];
                        }
                        this.ranks = data;
                    }
                    
                    this.total = this.countries[this.flag].newvalue;
                    this.changeWall(this.total);

                })
                .catch(error => {
                    // console.warn("Server Unavailable. Please try again later.")
                })
            }
        },
        scrollTo(){
            this.$refs.footer.scrollIntoView({ behavior: 'smooth' });
        },
        changeWall(value){
            const level1 =      10000000; //10m
            const level2 =     100000000; //100m
            const level3 =   10000000000; //10mrd
            const level4 =  100000000000; //100mrd
            if(value>=level4)
                this.wall = "radial-gradient(circle at 52% 37%, hsla(165,0%,91%,0.05) 0%, hsla(165,0%,91%,0.05) 15%,transparent 15%, transparent 65%,transparent 65%, transparent 100%),radial-gradient(circle at 70% 3%, hsla(165,0%,91%,0.05) 0%, hsla(165,0%,91%,0.05) 33%,transparent 33%, transparent 62%,transparent 62%, transparent 100%),radial-gradient(circle at 38% 28%, hsla(165,0%,91%,0.05) 0%, hsla(165,0%,91%,0.05) 15%,transparent 15%, transparent 94%,transparent 94%, transparent 100%),radial-gradient(circle at 12% 92%, hsla(165,0%,91%,0.05) 0%, hsla(165,0%,91%,0.05) 1%,transparent 1%, transparent 19%,transparent 19%, transparent 100%),radial-gradient(circle at 50% 84%, hsla(165,0%,91%,0.05) 0%, hsla(165,0%,91%,0.05) 28%,transparent 28%, transparent 96%,transparent 96%, transparent 100%),radial-gradient(circle at 11% 43%, hsla(165,0%,91%,0.05) 0%, hsla(165,0%,91%,0.05) 20%,transparent 20%, transparent 63%,transparent 63%, transparent 100%),radial-gradient(circle at 45% 11%, hsla(165,0%,91%,0.05) 0%, hsla(165,0%,91%,0.05) 19%,transparent 19%, transparent 65%,transparent 65%, transparent 100%),radial-gradient(circle at 90% 54%, hsla(165,0%,91%,0.05) 0%, hsla(165,0%,91%,0.05) 11%,transparent 11%, transparent 19%,transparent 19%, transparent 100%),radial-gradient(circle at 23% 100%, hsla(165,0%,91%,0.05) 0%, hsla(165,0%,91%,0.05) 35%,transparent 35%, transparent 86%,transparent 86%, transparent 100%),linear-gradient(0deg, rgb(95, 19, 0),rgb(187, 23, 4))";
            else if(value>=level3)
                this.wall = "radial-gradient(circle at 37% 80%, hsla(180,0%,7%,0.1) 0%, hsla(180,0%,7%,0.1) 45%,transparent 45%, transparent 73%,transparent 73%, transparent 100%),radial-gradient(circle at 60% 45%, hsla(180,0%,7%,0.1) 0%, hsla(180,0%,7%,0.1) 67%,transparent 67%, transparent 71%,transparent 71%, transparent 100%),radial-gradient(circle at 23% 84%, hsla(180,0%,7%,0.1) 0%, hsla(180,0%,7%,0.1) 55%,transparent 55%, transparent 97%,transparent 97%, transparent 100%),radial-gradient(circle at 52% 76%, hsla(180,0%,7%,0.1) 0%, hsla(180,0%,7%,0.1) 37%,transparent 37%, transparent 95%,transparent 95%, transparent 100%),radial-gradient(circle at 50% 81%, hsla(180,0%,7%,0.1) 0%, hsla(180,0%,7%,0.1) 79%,transparent 79%, transparent 85%,transparent 85%, transparent 100%),linear-gradient(45deg, rgb(31, 89, 11),rgb(104, 210, 51))";
            else if(value>=level2)
                this.wall = "radial-gradient(circle at 23% 4%, hsla(350,0%,85%,0.1) 0%, hsla(350,0%,85%,0.1) 11%,transparent 11%, transparent 40%,transparent 40%, transparent 100%),radial-gradient(circle at 55% 100%, hsla(350,0%,85%,0.1) 0%, hsla(350,0%,85%,0.1) 74%,transparent 74%, transparent 87%,transparent 87%, transparent 100%),radial-gradient(circle at 91% 68%, hsla(350,0%,85%,0.1) 0%, hsla(350,0%,85%,0.1) 82%,transparent 82%, transparent 84%,transparent 84%, transparent 100%),radial-gradient(circle at 60% 53%, hsla(350,0%,85%,0.1) 0%, hsla(350,0%,85%,0.1) 66%,transparent 66%, transparent 85%,transparent 85%, transparent 100%),radial-gradient(circle at 13% 90%, hsla(350,0%,85%,0.1) 0%, hsla(350,0%,85%,0.1) 10%,transparent 10%, transparent 11%,transparent 11%, transparent 100%),linear-gradient(0deg, rgb(147, 89, 251),rgb(77, 10, 183))";
            else if(value>=level1)
                this.wall = "linear-gradient(135deg, transparent 0%, transparent 17%,rgba(87, 146, 234,0.6) 17%, rgba(87, 146, 234,0.6) 59%,transparent 59%, transparent 64%,rgba(34, 81, 222,0.6) 64%, rgba(34, 81, 222,0.6) 100%),linear-gradient(45deg, transparent 0%, transparent 2%,rgb(87, 146, 234) 2%, rgb(87, 146, 234) 46%,rgb(114, 178, 239) 46%, rgb(114, 178, 239) 54%,transparent 54%, transparent 63%,rgb(7, 48, 216) 63%, rgb(7, 48, 216) 100%),linear-gradient(90deg, rgb(17,80,255),rgb(17,80,255))";
            else 
            this.wall = 'linear-gradient(0deg, rgb(147, 89, 251), rgb(77, 10, 183))';
            document.body.style.background = this.wall;
        }

    }

}



</script>