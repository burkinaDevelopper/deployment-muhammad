<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titles</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&family=Poppins:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/4.1.5/css/flag-icons.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('assets\css\titles.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
  
</head>
<body>

<section class="section-1">
  <!--
  0- separer height cub card 
  1- fini media screen titles
  2- threemedal table gold *3 silver *2 bronze *1 crown total pnt 
  3- season table 
  4- tabl world record
  5- tabl crown -->
  <!-- /* ##### " ###### card ####### " ###### */ -->
  <div class="cube">
    <div class="cub">
      <div class="card">
        <div class="layer layer-1">
          <div class="col col1">
            <div class="detail">
              <div class="flagMedal">
                <span class="flag-icon flag-icon-sa"></span>
                <span class="medal"><img src="{{ asset('assets\images\medalsilver.svg') }}" alt="season 1"></span>
              </div>
              <div class="name" id="title2" >
                <h4>565K</h4>
              </div>
            </div>
          </div>
          <div class="col col2">
            <div class="detail">
                <div class="flagMedal">
                  <span class="flag-icon flag-icon-ca"></span>
                  <span class="medal"><img src="{{ asset('assets\images\medalgold.svg') }}" alt="season 1"></span>
                </div>
                <div class="name" id="title2" >
                  <h4>987M</h4>
                </div>
            </div>
          </div>
          <div class="col col3">
            <div class="detail">
                <div class="flagMedal">
                  <span class="flag-icon flag-icon-dz"></span>
                  <span class="medal"><img src="{{ asset('assets\images\medalbronze.svg') }}" alt="season 1"></span>
                </div>
                  <div class="name" id="title2" >
                    <h4>568K</h4>
                  </div>
            </div>
          </div>
        </div>

        <div class="layer layer-2">
          <div class="col col1">
            <div class="detail">
                <div class="flagMedal">
                  <i class="fa-solid fa-globe"></i>
                </div>
                <div class="name">
                  <h4 class="worldwide">worldwide&nbsp;|&nbsp;</h4>
                  <h4>144B</h4>
                </div>
            </div>      
          </div>
          <div class="col col2">
            <div class="detail">
              <div class="flagMedal"> 
                <span class="live">LIVE</span>
                <span class="finish">FINISH</span>
              </div>
              <div class="name">
                <h4>season&nbsp;1</h4>
              </div>
            </div>
          </div>
          <div class="col col3">
            <div class="detail">
              <div class="flagMedal">
                <i class="fa-regular fa-chart-bar"></i>
              </div> 
              <div class="name" id="leaderboard">
                <h4>leaderboard</h4>
              </div>
            </div>
          </div>
        </div>
        
        <div class="layer layer-3">
          <div class="col col1">
            <div class="detail">
              <div class="flagMedal">
                <span class="flag-icon flag-icon-ad"></span>
                <span class="medal"><img src="{{ asset('assets\images\shield.svg') }}" alt="season 1"></span>
              </div>
                <div class="name">
                    <h4>124M</h4>
                </div>
            </div>
          </div>
          <div class="col col2">
            <div class="detail">
              <div class="flagMedal">
                <img src="{{ asset('assets\images\threemedal.svg') }}" alt="season 1">
              </div>
              <div class="name" id="title1" >
                 <h4>titles</h4>
                </div>
            </div>
          </div>
          <div class="col col3">
            <div class="detail">
                <div class="flagMedal">
                  <span class="flag-icon flag-icon-ml"></span>
                  <span class="medal"><img src="{{ asset('assets\images\crown.svg') }}" alt="season 1"></span>
                </div>
                <div class="name" id="title2" >
                 <h4>986M</h4>
                </div>
            </div>
          </div>
        </div>
      </div>
      <div class="leaderboard rotate">
        <div class="close"><i class="fas fa-times"></i></div>
        <div class="up">
          <span class="season">season&nbsp;<span>1</span></span>
        </div>
        <div class="down">
          <ol class="scroller">
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-ca"></span></div>
                  <div class="name">canada</div>
                </div>
                <div class="total">124,325,124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-ma"></span></div>
                  <div class="name">morocco</div>
                </div>
                <div class="total">325,124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-dz"></span></div>
                  <div class="name">algeria</div>
                </div>
                <div class="total">124,325,124</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-fr"></span></div>
                  <div class="name">france</div>
                </div>
                <div class="total">124,325,124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-us"></span></div>
                  <div class="name">united staste</div>
                </div>
                <div class="total">325,124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-ga"></span></div>
                  <div class="name">gabon</div>
                </div>
                <div class="total">124,325,124</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-ta"></span></div>
                  <div class="name">taiwan</div>
                </div>
                <div class="total">124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-al"></span></div>
                  <div class="name">germany</div>
                </div>
                <div class="total">124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-us"></span></div>
                  <div class="name">united staste</div>
                </div>
                <div class="total">325,124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-ga"></span></div>
                  <div class="name">gabon</div>
                </div>
                <div class="total">124,325,124</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-ta"></span></div>
                  <div class="name">taiwan</div>
                </div>
                <div class="total">124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-al"></span></div>
                  <div class="name">germany</div>
                </div>
                <div class="total">124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-al"></span></div>
                  <div class="name">germany</div>
                </div>
                <div class="total">124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-al"></span></div>
                  <div class="name">germany</div>
                </div>
                <div class="total">124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-al"></span></div>
                  <div class="name">germany</div>
                </div>
                <div class="total">124,789</div>
              </div>
            </li>
            <li>
              <div class="country">
                <div class="flagname">
                  <div class="flag"><span class="flag-icon flag-icon-al"></span></div>
                  <div class="name">germany</div>
                </div>
                <div class="total">124,789</div>
              </div>
            </li>
          </ol>
        </div>
      </div>
      <div class="title rotate">
        title
      </div>
      <div class="world-record rotate">
       world-record
      </div>
    </div>
  </div>
</section>







<h1 style="margin-top: 200vh;color: red;" id="hamza">hamza</h1>



<script>
    $(document).ready(function(){
      $('#title1,#title2,#title3').on('click', function(){
        $('.rotate').addClass('test');
        $('.card').addClass('card-a');
        $('.title').addClass('title-a');
      });
      $('#world-record').on('click', function(){
        $('.rotate').addClass('test');
        $('.card').addClass('card-a');
        $('.world-record').addClass('world-record-a');
      });
      $('#leaderboard').on('click', function(){
        $('.rotate').addClass('test');
        $('.card').addClass('card-a');
        $('.leaderboard').addClass('leaderboard-a');
      });
      $('.leaderboard').on('click', function(){
        $(this).addClass('test3');
        $('.card').removeClass('card-a');
        $('.rotate').removeClass('test');
        $('.card').addClass('card-a2');
        $('.rotate').addClass('test2');
      });
      // $('.world-record').on('click', function(){
      //   $('.card').removeClass('card-a');
      //   $('.rotate').removeClass('world-record-a test');
      // });
      // $('.leaderboard').on('click', function(){
      //   $('.card').removeClass('card-a');
      //   $('.rotate').removeClass('leaderboard-a test');
      // });
    });












  function nFormatter(num, digits) {
  const looklayer = [
    { value: 1, symbol: "" },
    { value: 1e3, symbol: "k" },
    { value: 1e6, symbol: "M" },
    { value: 1e9, symbol: "G" },
    { value: 1e12, symbol: "T" },
    { value: 1e15, symbol: "P" },
    { value: 1e18, symbol: "E" }
  ];
  const rx = "/\.0+$|(\.[0-9]*[1-9])0+$/";
  var item = looklayer.slice().reverse().find(function(item) {
    return num >= item.value;
  });
  return item ? (num / item.value).toFixed(digits).replace(rx, "$1") + item.symbol : "0";
}

/*
 * Tests
 */
const tests = [
  { num: 0, digits: 1 },
  { num: 12, digits: 1 },
  { num: 1234, digits: 1 },
  { num: 100000000, digits: 1 },
  { num: 299792458, digits: 1 },
  { num: 759878, digits: 1 },
  { num: 759878, digits: 0 },
  { num: 123, digits: 1 },
  { num: 123.456, digits: 1 },
  { num: 123.456, digits: 2 },
  { num: 123.456, digits: 4 }
];
tests.forEach(function(test) {
 // console.log("nFormatter(" + test.num + ", " + test.digits + ") = " + nFormatter(test.num, test.digits));
});  
</script>
<!-- /* ##### " ###### model ####### " ###### */ -->
<!-- <div class="cr">
  <div class="cube">
    <div class="main">main</div>
    <div class="top">top</div>
    <div class="front">front</div>
    <div class="left">left</div>
    <div class="back">back</div>
    <div class="right">right</div>
    <div class="layer-3">layer-3</div>
  </div>
</div> -->
</body>
</html>