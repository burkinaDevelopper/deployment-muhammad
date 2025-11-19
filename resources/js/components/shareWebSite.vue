<style>
.Share  {
    position: absolute;
    left: 10px;
    top: 0;
    color:  #f2f2f2;
    -webkit-text-stroke: 1.5px rgb(0, 0, 0);
    font-size: 2.5em;
    cursor: pointer;
    transition: transform .2s;
    z-index: 1;
}
.Share:hover{
    color:  #0099ff;
    text-shadow: 5px 5px 20px rgba(0, 0, 0, 0.2);
}
.popup {
    position: absolute;
    background-color: rgb(0, 0, 0,0.4);
    z-index: 2;
}
.popup .card {
    width: 98%;
    margin: 0 auto;
    max-width: 500px;
    height: auto;
    background-color: rgb(255, 255, 255);
    padding: 0 20px;
    border-radius: 6px;
    overflow: auto;
}
.popup .card .c-header {
    height: 50px;
    margin-bottom: 10px;
    border-bottom: .5px solid rgb(0, 0, 0,0.2);
    font-size: 18px;
}
.popup .card .c-body {
    font-size: 30px;
    margin-bottom: 20px;
    max-height: 50vh;
    color: #6c757d;
}
.popup .card .c-body  div {
    min-width: 50px;
    display: flex;
    justify-content: center;
    color: #6c757d;
    overflow: hidden;
    text-overflow: ellipsis;
    cursor: pointer;
    transition: transform .3s;
}
.popup .card .c-body  .network:hover small {
    /* display: flex; */
}
.popup .card .c-body  span i:hover {
    color: #008cff;
}
/* ########## media screen ############# */
/* ########## 280 < ############# */
@media  screen and (max-width:130px){

}
@media  screen and (max-width:280px){
    .Share  {
        -webkit-text-stroke: 1px rgb(0, 0, 0,0.6);
        text-shadow: 1px 2px 3px rgba(0, 0, 0, 0.2);
        font-size: 1.1em;
    }
    .popup .card .c-body  {
        font-size: 25px;
    }
    .popup .card .c-header {
        height: 40px;
        font-size: 14px;
    }
}
/* ########## [280 - 450] ############# */   
@media  screen and (min-width:280px) and (max-width:450px){
    .Share  {
        -webkit-text-stroke: 1px rgb(0, 0, 0,0.8);
        text-shadow: 2px 3px 5px rgba(0, 0, 0, 0.2);
        font-size: 1.5em;
    }
}
/* ########## [450 - 500] ############# */
@media  screen and (min-width:450px) and (max-width:500px){
    .Share  {
        -webkit-text-stroke: 1px rgb(0, 0, 0,0.8);
        text-shadow: 2px 3px 5px rgba(0, 0, 0, 0.2);
        font-size: 1.5em;
    }
}
/* ########## [500 - 750] ############# */
@media  screen and (min-width:500px) and (max-width:750px){
    .Share  {
        -webkit-text-stroke: 1px rgb(0, 0, 0);
        text-shadow: 3px 4px 6px rgba(0, 0, 0, 0.2);
        font-size: 2em;
    }    
}
/* ########## [ 750 - 900] ############# */
@media  screen and (min-width:750px) and (max-width:900px){
    .Share  {
        -webkit-text-stroke: 1px rgb(0, 0, 0);
        text-shadow: 3px 4px 6px rgba(0, 0, 0, 0.2);
        font-size: 2.5em;
    }
}

</style>

<template>
    <div class="Share" v-on:click='isOpen = !isOpen'>
        <i class="fa-solid fa-share"></i>
    </div>
    <div class="popup df-jcc-aic w-100 h-100" v-show="isOpen" v-on:click.self='isOpen = !isOpen'>
        <div class="card">
            <div class="c-header df-jcsb-aic w-100">
                <span>Share</span>
                <span v-on:click='isOpen = !isOpen'><i class="fas fa-times"></i></span>
            </div>
            <div class="c-body w-100 df-jcc-fww gap-20">
                <div class="copy-link df-fdc-jcc-aic" @click="copy()">
                    <span v-show="!isCopy">
                        <i class="fa-solid fa-link fs-16"></i>
                    </span>
                    <small  v-show="!isCopy" class="fs-14">link</small>
                    <span v-show="isCopy" class="df-fdc-jcc-aic">
                        <i class="fa-solid fa-check"></i>
                    </span>
                    <small  v-show="isCopy" class="fs-14">copied</small>
                </div>
                <div class="more df-fdc-jcc-aic" v-if="isShareSupported" @click="shareLocally">
                    <span>
                        <i class="fa-solid fa-ellipsis"></i>
                    </span>
                    <small class="fs-14">more</small>
                </div>
                <div
                v-for="(details, network) in networks"
                :key="network"
                @click="share(network)"
                class="df-fdc-jcc-aic network"
                >
                    <span v-html="details.icon || ''" :style="{ color: details.color || '#444'}"></span>
                    <small class="fs-14 d-none">{{ network.charAt(0).toUpperCase() + network.slice(1) }}</small>
                </div>
            </div>
        </div>
    </div>

</template>
    
    
<script>
    
export default {
    data() {
        return{
            url: "",
            title:"Sending Salat on the Prophet ﷺ.",
            hashtags:"global_salat,send_salat",
            description: "SEND SALAT",
            isOpen: false,
            isCopy: false,
            isShareSupported: true,
            networks: {
                twitter: {
                    url: 'https://twitter.com/intent/tweet?text=@t&url=@u&hashtags=@h@tu',
                    icon: '<i class="fa-brands fa-x-twitter"></i>',
                    color: '#1c96e8'
                },
                buffer: {
                    url: 'https://bufferapp.com/add?text=@t&url=@u',
                    icon: '<i class="fa-brands fa-buffer"></i>',
                    color: '#168EEA'
                },
                email: {
                    url: 'mailto:?subject=@t&body=@u%0D%0A@d',
                    icon: '<i class="fa-solid fa-envelope"></i>',
                    color: '#D44638'
                },
                evernote: {
                    url: 'https://www.evernote.com/clip.action?url=@u&title=@t',
                    icon: '<i class="fa-brands fa-evernote"></i>',
                    color: '#2dbe60'
                },
                facebook: {
                    url: 'https://www.facebook.com/sharer/sharer.php?u=@u&title=@t&description=@d&quote=@q&hashtag=@h',
                    icon: '<i class="fa-brands fa-facebook"></i>',
                    color: '#3b5998'
                },
                whatsapp: {
                    url: 'https://api.whatsapp.com/send?text=@t%0D%0A@u%0D%0A@d',
                    icon: '<i class="fa-brands fa-whatsapp"></i>',
                    color: '#25D366'
                },
                flipboard: {
                    url: 'https://share.flipboard.com/bookmarklet/popout?v=2&url=@u&title=@t',
                    icon: '<i class="fa-brands fa-flipboard"></i>',
                    color: '#E12828'
                },
                hackernews: {
                    url: 'https://news.ycombinator.com/submitlink?u=@u&t=@t',
                    icon: '<i class="fa-brands fa-hacker-news"></i>',
                    color: '#FF6600'
                },
                instapaper: {
                    url: 'http://www.instapaper.com/edit?url=@u&title=@t&description=@d',
                    icon: '<i class="fa-solid fa-i"></i>',
                    color: '#1F1F1F'
                },
                line: {
                    url: 'http://line.me/R/msg/text/?@t%0D%0A@u%0D%0A@d',
                    icon: '<i class="fa-brands fa-line"></i>',
                    color: '#00B900'
                },
                linkedin: {
                    url: 'https://www.linkedin.com/shareArticle?url=@u',
                    icon: '<i class="fa-brands fa-linkedin"></i>',
                    color: '#0077b5'
                },
                messenger: {
                    url: 'fb-messenger://share/?link=@u',
                    icon: '<i class="fa-brands fa-facebook-messenger"></i>',
                    color: '#0084FF'
                },
                odnoklassniki: {
                    url: 'https://connect.ok.ru/dk?st.cmd=WidgetSharePreview&st.shareUrl=@u&st.comments=@t',
                    icon: '<i class="fa-brands fa-odnoklassniki"></i>',
                    color: '#FF7700'
                },
                pinterest: {
                    url: 'https://pinterest.com/pin/create/button/?url=@u&media=@m&description=@t',
                    icon: '<i class="fa-brands fa-pinterest"></i>',
                    color: '#BD081C'
                },        
                baidu: {
                    url: 'http://cang.baidu.com/do/add?iu=@u&it=@t',
                    icon: '<i class="fa-solid fa-paw"></i>',
                    color: '#de0f17'
                },
                pocket: {
                    url: 'https://getpocket.com/save?url=@u&title=@t',
                    icon: '<i class="fa-brands fa-get-pocket"></i>',
                    color: '#EF4056'
                },
                quora: {
                    url: 'https://www.quora.com/share?url=@u&title=@t',
                    icon: '<i class="fa-brands fa-quora"></i>',
                    color: '#B92B27'
                },
                reddit: {
                    url: 'https://www.reddit.com/submit?url=@u&title=@t',
                    icon: '<i class="fa-brands fa-reddit"></i>',
                    color: '#FF5700'
                },
                skype: {
                    url: 'https://web.skype.com/share?url=@t%0D%0A@u%0D%0A@d',
                    icon: '<i class="fa-brands fa-skype"></i>',
                    color: '#00AFF0'
                },
                sms: {
                    url: 'sms:?body=@t%0D%0A@u%0D%0A@d',
                    icon: '<i class="fa-solid fa-sms"></i>',
                    color: '#39ff5a'
                },
                stumbleupon: {
                    url: 'https://www.stumbleupon.com/submit?url=@u&title=@t',
                    icon: '<i class="fa-brands fa-stumbleupon-circle"></i>',
                    color: '#f74425'
                },
                telegram: {
                    url: 'https://t.me/share/url?url=@u&text=@t%0D%0A@d',
                    icon: '<i class="fa-brands fa-telegram"></i>',
                    color: '#0088cc'
                },
                tumblr: {
                    url: 'https://www.tumblr.com/share/link?url=@u&name=@t&description=@d',
                    icon: '<i class="fa-brands fa-tumblr"></i>',
                    color: '#35465C'
                },
                viber: {
                    url: 'viber://forward?text=@t%0D%0A@u%0D%0A@d',
                    icon: '<i class="fa-brands fa-viber"></i>',
                    color: '#665CAC'
                },
                vk: {
                    url: 'https://vk.com/share.php?url=@u&title=@t&description=@d&image=@m&noparse=true',
                    icon: '<i class="fa-brands fa-vk"></i>',
                    color: '#4C75A3'
                },
                weibo: {
                    url: 'http://service.weibo.com/share/share.php?url=@u&title=@t&pic=@m',
                    icon: '<i class="fa-brands fa-weibo"></i>',
                    color: '#E71F19'
                },
                wordpress: {
                    url: 'https://wordpress.com/press-this.php?u=@u&t=@t&s=@d&i=@m',
                    icon: '<i class="fa-brands fa-wordpress"></i>',
                    color: '#21759B'
                },
                xing: {
                    url: 'https://www.xing.com/social/share/spi?op=share&url=@u&title=@t',
                    icon: '<i class="fa-brands fa-xing"></i>',
                    color: '#026466'
                },
                yammer: {
                    url: 'https://www.yammer.com/messages/new?login=true&status=@t%0D%0A@u%0D%0A@d',
                    icon: '<i class="fa-brands fa-yammer"></i>',
                    color: '#1067B3'
                }
            }
        }
    },
    created() {
        // Check if the Web Share API is supported
        this.isShareSupported = navigator.share;
        // Copier l'URL actuelle
        this.url = window.location.href;
    },
    methods: {
        shareLocally() {
            if (navigator.share) {
                navigator.share({
                    title: this.title,
                    text: this.hashtags,
                    url: this.url,
                }).then(() => {
                    // console.log('Thanks for sharing!');
                }).catch((err) => {
                    // console.error('Error sharing:', err);
                });
            }
        },
        copy(){
            this.isCopy = !this.isCopy;
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(function() {
            }).catch(function(err) {
                // console.error('Could not copy URL: ', err);
            });
            setTimeout(function () { this.isCopy = !this.isCopy;}.bind(this), 1000);
        },
        share(network) {
            const shareUrl = this.networks[network].url
                .replace('@u', encodeURIComponent(this.url))
                .replace('@t', encodeURIComponent(this.title))
                .replace('@d', encodeURIComponent(this.description))
                .replace('@q', encodeURIComponent(this.title))
                .replace('@h', encodeURIComponent(this.hashtags))
                .replace('@tu', encodeURIComponent('')); // Add Twitter username if needed

            window.open(shareUrl, '_blank');
        },
    }
    
    
    }
    
    
    
</script>
