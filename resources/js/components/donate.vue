<template>
        <div class="container">
            <h4>ساعدنا في تغطية تكاليف الخادم — بدعمك تستمر المنصة</h4>
            <h4>Help us cover the server costs — with your support, the platform continues to thrive.</h4>
           
            <div class="info-section">
                <h2>💳 Donate with Bank Transfer (CIH)</h2>
                <div class="info-item">
                    <span>Account Holder: <b>HAMZA AITLAARABI</b></span>
                    <button class="copy-btn" @click="copyToClipboard('HAMZA AITLAARABI', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>RIB: <b>230 780 3934 9332 1103 3600 42</b></span>
                    <button class="copy-btn" @click="copyToClipboard('230780393493321103360042', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>IBAN: <b>MA64 230 780 3934 9332 1103 3600 42</b></span>
                    <button class="copy-btn" @click="copyToClipboard('MA64230780393493321103360042', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>SWIFT / BIC: <b>CIHMMAMC</b></span>
                    <button class="copy-btn" @click="copyToClipboard('CIHMMAMC', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>CIH TO CIH: <b>3934 9332 1103 3600</b></span>
                    <button class="copy-btn" @click="copyToClipboard('3934933211033600', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>Telephone: <b>+212 6 41 22 73 93</b></span>
                    <button class="copy-btn" @click="copyToClipboard('+212 6 41 22 73 93', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>Gmail: <b>hamzalaarabi.98@gmail.com</b></span>
                    <button class="copy-btn" @click="copyToClipboard('hamzalaarabi.98@gmail.com', $event)">Copy</button>
                </div>
            </div>
           
            <div class="info-section d-none">
                <h2>🏣 Donate with Payment Agencies</h2>
                <div class="payment-agencies">
                    <div>
                        <img :src="barid" alt="Barid Cash" style="width: 50px; height: 50px;">
                    </div>
                    <div>
                        <img :src="cash" alt="Cash Plus" style="width: 50px; height: 50px;">
                    </div>
                    <div>
                        <img :src="western" alt="Western Union" style="width: 50px; height: 50px;">
                    </div>
                    <div>
                        <img :src="wafacash" alt="Wafacash" style="width: 50px; height: 50px;">
                    </div>
                </div>
                <div class="info-item">
                    <span>Account Holder: <b>HAMZA AITLAARABI</b></span>
                    <button class="copy-btn" @click="copyToClipboard('HAMZA AITLAARABI', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>CIN: <b>BE902227</b></span>
                    <button class="copy-btn" @click="copyToClipboard('BE902227', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>Telephone: <b>+212 6 41 22 73 93</b></span>
                    <button class="copy-btn" @click="copyToClipboard('+212 6 41 22 73 93', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>Gmail: <b>hamzalaarabi.98@gmail.com</b></span>
                    <button class="copy-btn" @click="copyToClipboard('hamzalaarabi.98@gmail.com', $event)">Copy</button>
                </div>
            </div>
           
            <div class="info-section d-none">
                <h2>💳 Donate with Bank Transfer (Attijari wafa bank)</h2>
                                <div class="info-item">
                    <span>Account Holder: HAMZA AIT LAARABI</span>
                    <button class="copy-btn" @click="copyToClipboard('HAMZA AIT LAARABI', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>IBAN: MA64 007 780 0006 2840 0030 6426 62</span>
                    <button class="copy-btn" @click="copyToClipboard('MA64 007 780 0006284000306426 62', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>SWIFT / BIC: BCMAMAMC</span>
                    <button class="copy-btn" @click="copyToClipboard('BCMAMAMC', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>RIB: 007 780 0006 2840 0030 6426 62</span>
                    <button class="copy-btn" @click="copyToClipboard('007 780 0006284000306426 62', $event)">Copy</button>
                </div>
                <div class="info-item">
                    <span>Attijari TO Attijari: 0006 2840 0030 6426</span>
                    <button class="copy-btn" @click="copyToClipboard('0006284000306426', $event)">Copy</button>
                </div>
            </div>
        </div>
</template>
<script>

import barid from "../assets/barid.png";
import cash from "../assets/cash.jpg";
import western from "../assets/western.jpg";
import wafacash from "../assets/wafacash.png";

export default {
   
    data() {
      return {
            barid: barid,
            cash: cash,
            western: western,
            wafacash: wafacash
      }
    },
    mounted() {
            //   
    },
    methods: {
        async copyToClipboard(text, event) {
                    try {
                        await navigator.clipboard.writeText(text);
                        
                        // Visual feedback
                        const button = event.target;
                        const originalText = button.textContent;
                        
                        button.textContent = 'Copied!';
                        button.classList.add('copy-success');
                        
                        setTimeout(() => {
                            button.textContent = originalText;
                            button.classList.remove('copy-success');
                        }, 2000);
                        
                    } catch (err) {
                        // Fallback for older browsers
                        const textArea = document.createElement('textarea');
                        textArea.value = text;
                        textArea.style.position = 'fixed';
                        textArea.style.left = '-999999px';
                        textArea.style.top = '-999999px';
                        document.body.appendChild(textArea);
                        textArea.focus();
                        textArea.select();
                        
                        try {
                            document.execCommand('copy');
                            const button = event.target;
                            const originalText = button.textContent;
                            
                            button.textContent = 'Copied!';
                            button.classList.add('copy-success');
                            
                            setTimeout(() => {
                                button.textContent = originalText;
                                button.classList.remove('copy-success');
                            }, 2000);
                        } catch (err) {
                            console.error('Failed to copy text: ', err);
                        }
                        
                        document.body.removeChild(textArea);
                    }
                }
    }
}
</script>
<style>
         /* color bg color */

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #f2f2f2;
            border-radius: 15px;
            padding: 30px;
            height: 90vh;
            overflow: scroll;

        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #444;
            font-weight: 600;
        }

        .info-section {
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            border: 1px solid rgba(0, 0, 0, 0.2);
        }

        .info-section h2 {
            color: #444;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .info-item {
            display: grid;
            /* justify-content: space-between;
            justify-content: center; */
            /* flex-wrap: wrap; */
            align-items: center;
            margin-bottom: 15px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            color: #444;
            border: 1px solid rgba(0, 0, 0, 0.2);
            gap: 15px
        }

        .copy-btn {
            background: linear-gradient(135deg, rgb(147, 89, 251), rgb(77, 10, 183));
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(147, 89, 251, 0.3);
        }

        .copy-btn:active {
            transform: translateY(0);
        }

        .copy-success {
            background: linear-gradient(135deg, #10b981, #059669) !important;
        }
        /* end bg color */
        .container {
            max-width: 800px;
            margin: 0 auto;
            border-radius: 10px;
            padding: 30px;
        }
        
        h4 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
            color: #444;
        }
        
        h2 {
            font-size: 20px;
            margin: 25px 0 15px;
            color: #444;
            border-bottom: 1px solid rgba(0, 0, 0, 0.3);
            padding-bottom: 8px;
        }
        
        .info-section {
            margin-bottom: 30px;
        }
        
        .info-item {
            margin-bottom: 15px;
            font-size: 16px;
            
        }

        .payment-agencies {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        /* Responsive styles */
        @media screen and (max-width: 250px) {
            .container {
                padding: 15px;
            }
            
            h1 {
                font-size: 18px;
            }
            
            h2 {
                font-size: 16px;
            }
            
            .info-item{
                font-size: 12px;
            }
        }
        
        @media screen and (min-width: 251px) and (max-width: 500px) {
            .container {
                padding: 20px;
            }
            
            h1 {
                font-size: 20px;
            }
            
            h2 {
                font-size: 18px;
            }
            
            .info-item{
                font-size: 14px;
            }
        }
        
        @media screen and (min-width: 501px) and (max-width: 700px) {
            .container {
                padding: 25px;
            }
            
            h1 {
                font-size: 22px;
            }
            
            h2 {
                font-size: 19px;
            }
    }
   
</style>