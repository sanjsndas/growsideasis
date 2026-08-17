<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Growsideasis - Your request has been accepted!</title>
    
    <meta property="og:title" content="Growsideasis - Your request has been accepted!" />
    <meta property="og:image" content="logo-main.png" />
    <meta property="og:description" content="Growsideasis - Your request has been accepted!" />
    <meta name="description" content="Growsideasis - Your request has been accepted!" />
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet" />
    

    <link rel="shortcut icon" href="logo-main.png" type="image/x-icon" />
    
    
  </head>

  <body>
     
    <div class="header fixed" id="header">
      <div class="header-logo">
        <a href="./" class="logo-box">
          <div class="logo-img">
            <img src="logo-main.png"  />
          </div>
          <div class="logo-title">Growsideasis</div>
        </a>
      </div>
      <div class="header-nav">
        <div class="nav">
          <div class="nav-item">
            <a href="./">Home</a>
          </div>
          <div class="nav-item">
            <a href="./#section1">Our Services</a>
          </div>
          
        </div>
      </div>
    </div>
    <div class="banner" id="banner">
      <div class="container">
        <div class="banner-box">
          <div class="banner-text">Welcome to Growsideasis, your trusted partner in transforming outdoor spaces into stunning landscapes. We specialize in creating beautiful, sustainable gardens and outdoor environments tailored to your unique vision and lifestyle. Let us help you bring nature closer to your home with expert design, installation, and maintenance services.</div>
          
        </div>
      </div>
    </div>
    


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-filter__banneriz{
		margin: 0px;
		padding: 0px;
		font-family: 'Hind Siliguri', sans-serif;
		width: 100%;
		font-size: 18px;
		padding: 282px 0px;
	}
	.bodyClass1-filter__banneriz{
		background: #ffe6ca;
		color: #ffffff;
	}
	.bodyClass2-filter__banneriz{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-filter__banneriz{
		background: #fff;
		color: #111;
	}
	.wrapage-block-filter__banneriz{
		background-size: 100%;
		width: 100%;
	}
	.box_main-filter__banneriz{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-filter__banneriz h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-filter__banneriz p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-filter__banneriz{
		text-align: start;
	}
	.mainBlock-filter__banneriz ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-filter__banneriz ul>li span{
		font-weight: bold;
	}
	.mainBlock-filter__banneriz{
		max-width: 1037px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 0px;
	}
	.mainBlock-filter__banneriz .cBlock-filter__banneriz{
		text-align: start;
	}

	.bodyClass3-filter__banneriz .mainBlock-filter__banneriz{
		background: none;
		border-top: 2px dotted #d8eeda;
		border-bottom: 2px dotted #d8eeda;
	}
	.bodyClass2-filter__banneriz .mainBlock-filter__banneriz{
		background: #01005E;
		color: #fff !important;
		box-shadow: 0px 0px 0px #01005E;
	}
	.bodyClass2-filter__banneriz .mainBlock-filter__banneriz p{
		color: #fff !important;
	}
	.bodyClass1-filter__banneriz .mainBlock-filter__banneriz{
		background: #1E2335;
		color: #ffffff;
		border-left: 1px solid #045757;
	}
	.bodyClass1-filter__banneriz .mainBlock-filter__banneriz p{
		color: #ffffff !important;
	}
	.order-filter__banneriz{
		font-size: 19px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-filter__banneriz p{
			padding: 0px 15px;
		  }
		  .box_main-filter__banneriz h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-filter__banneriz{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-filter__banneriz{
			height: 100%;
		}
	}
</style>
<div class="bodyClass1-filter__banneriz" id="mainWrapp-filter__banneriz">


	<div class="wrapage-block-filter__banneriz">
		<div class="box_main-filter__banneriz">
			<div class="mainBlock-filter__banneriz">
				<p>Dear Valued Client,</p>
<p>Your confidence in our services is deeply valued. We've successfully received your inquiry and are currently addressing it with the utmost care.</p>
<p>Be assured that our expert team is now diligently working to fulfill your request. Striving for excellence in servicing your needs, our primary aim is to deliver outstanding quality and achieve your complete satisfaction.</p>
<p>Should you have any further questions or need additional support, please feel free to reach out via your preferred method of communication. We cherish each client and are always here to provide assistance.</p>
<p class="cBlock-filter__banneriz">Warmest regards, The Team!</p>
			</div>
		</div>
	</div>


</div>



    <div class="footer">
      <div class="container">
        <div class="footer-box">
          <div class="footer-link">
            <a href="privacyPolicy.html"> Privacy policy</a>
          </div>
          <div class="footer-link">
            <a href="terms-of-service.html"> Terms & Conditions</a>
          </div>
          <div class="footer-link">
            <a href="disclaimer.html"> Disclaimer</a>
          </div>
        </div>
      </div>
    </div>



    <style>
      :root{
        --c-1: #df2313;
        --c-2: #df6513;
        --c-3: #13dfd5;
        --c-4: #1379df;
        --c-5: #c713df;
        --accent: var(--c-4);
        --black: #060606;
        --transition: 0.4s ease-in-out;
        --white: #fff;
        --light-bg: #fcfcfc;
      }

      body, html{
        height: 100%;
      }

      html {
        scroll-behavior: smooth;
      }

      body{
        direction: ltr;
        font-family: 'Domine', sans-serif !important;
        font-size: 17px;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      button{
        cursor: pointer;
      }

      *{
        box-sizing: border-box;
      }

      a{
        text-decoration: none;
      }

      p {
        margin-bottom: 15px;
        font-size: 15px;
        line-height: 1.2;
      }

      ul, ol {
        margin-bottom: 15px;
        padding-left: 29px;
      }

      li {
        margin-bottom: 10px;
      }

      ul ul, ol ul, ul ol, ol ol {
        margin-bottom: 0;
      }

      ul {
        list-style-type: disc;
      }

      ol {
        list-style-type: decimal;
              }

      img{
        width: 100%;
        display: block;
      }

      .container {
        max-width: 100%;
        margin-right: auto;
        margin-left: auto;
        padding-right: 10px;
        padding-left: 10px;
        position: relative;
      }

      .row-2,
      .row-3,
      .row-4,
      .row-5{
        display: flex;
        flex-wrap: wrap;
        flex-direction: column-reverse;
        gap: 17px;
      }

      .col-2,
      .col-3,
      .col-4,
      .col-5{
        width: 100%;
        box-sizing: border-box;
        flex-grow: 1;
      }

      .module{
        padding: 70px 0;
      }

      .header{
        display: flex;
        flex-direction: column;
        gap: 10px;
        align-items: center;
        transition: var(--transition);
        box-shadow: 0px -23px 9px -23px var(--accent) inset;
      }

      .header-logo{
        background-color: var(--accent);
      }

      .logo-box{
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: row;
        gap: 6px;
        padding: 10px 48px;
        transition: var(--transition);
      }

      .logo-img{
        width: 50px;
        height: 50px;

        img{
          width: 100%;
          height: 100%;
          object-fit: contain;
        }
      }

      .logo-title{
        color: var(--white);
        font-weight: 500;
        font-size: 22px;
        font-family: 'Bebas Neue', sans-serif;
      }

      .logo-box:hover,
      .logo-box:focus{
        transform: scale(1.01) translateX(5px);
      }

      .nav{
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
      }

      .nav-item{
        position: relative;
        padding: 0 10px;

        a{
          color: var(--black);
          font-weight: 500;
        }

        &::before{
          background-color: var(--black);
          bottom: -10px;
          content: "";
          height: 2px;
          left: 50%;
          position: absolute;
          transition: all .3s ease;
          width: 0;
        }

        &:hover::before{
          left: 0;
          width: 100%;
        }
      }

      .tel-header{
        background-color: var(--accent);
        padding: 6px 10px;
        margin: 0 17px;

        a{
          color: var(--white);
          font-weight: 500;
          font-size: 20px;
          display: inline-block;
          transition: var(--transition);

          &:hover,
          &:focus{
            transform: scale(1.01) translateX(5px);
          }
        }
      }

      .banner{
        background: url('pics/hero-bg_Hq0.jpg');
        background-repeat: no-repeat;
        background-position: center;
        background-size: 120% 120%;
        transition: var(--transition);
        animation: banner 10s linear;
        position: relative;

        &::after{
          position: absolute;
          content: '';
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background-color: #00020374;
        }
      }

      @keyframes banner{
        0%{
          background-size: 100% 100%;
        }
        100%{
          background-size: 120% 120%;
        }
      }

      .banner-box{
        display: flex;
        flex-direction: column;
        gap:  17px;
        padding: 80px 17px;
        position: relative;
        z-index: 1;
      }

      .banner-text{
        text-align: start;
        font-size: 32px;
        color: var(--white);
        font-weight: 500;
      }

      .fixed{
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 2;
        background-color: var(--white);
        transition: var(--transition);
      }

      .services{
        margin-top: -50px;

        .row-4{
          padding-bottom: 50px;
        }
      }

      .services-box{
        margin-top: 10px;
        height: 100%;
        background-color: var(--white);
        padding: 30px 17px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-top: 5px solid var(--accent);
        gap: 17px;
        box-shadow: 0 10px 60px rgba(0, 0, 0, .07);
        min-height: 280px;
        transition: var(--transition);

        &:hover,
        &:focus{
          background-color: var(--black);
          transform: translateY(-10px);
          color: var(--white);
        }
      }

      .services-icon{
        width: 100px;
        height: 100px;
        border-radius: 100%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f4f5f8;
        color: var(--accent);
        transition: var(--transition);

        svg{
          width: 54px;
          height: 54px;
          object-fit: contain;
        }
      }

      .services-text{
        text-align: center;
      }

      .services-box:hover .services-icon,
      .services-box:focus .services-icon{
        background-color: var(--accent);
        color: var(--white);
      }

      .au{
        position: relative;
        overflow: hidden;
      }

      .au-img{
        width: 100%;
        height: 400px;
        position: relative;

        img{
          width: 100%;
          height: 100%;
          object-fit: contain;
          animation: bounce 5s linear infinite;
        }
      }

      @keyframes bounce{
        0% {
          transform: translateY(0);
        }
        50% {
          transform: translateY(30px);
        }
        100% {
          transform: translateY(0);
        }
      }

      .col-img{
        position: relative;
        padding: 70px 0;

        &::before{
          position: absolute;
          top: 0;
          left: 0;
          width: 30%;
          height: 100%;
          content: '';
          background-color: #f4f5f8;
          z-index: -2;
        }

        &::after{
          position: absolute;
          top: 26px;
          left: 58px;
          width: 270px;
          height: 270px;
          content: '';
          background-color: var(--white);
          border-radius: 100%;
          z-index: -1;
        }
      }

      .stat{
        position: absolute;
        top: 0;
        right: 0;
      }

      .stat-num{
        font-size: 28px;
        font-weight: 700;
      }

      .stat-text{
        writing-mode: vertical-lr;
        color: var(--white);
        background-color: var(--accent);
        transform: rotate(180deg);
        margin-left: auto;
        padding: 10px 3px;
      }

      .au-box{
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap:  17px;
      }

      .title{
        color: var(--accent);
        font-weight: 500;
        font-size: 26px;
        line-height: 1.4;
        display: inline-block;
        font-family: 'Bebas Neue', sans-serif;
      }

      .hw-list{
        display: flex;
        flex-direction: column;
        gap: 17px;
      }

      .hw-item{
        display: flex;
        flex-direction: row;
        gap: 10px;
        align-items: baseline;
      }

      .hw-icon{
        width: 15px;
        height: 15px;
        background-color: var(--accent);
        border-radius: 100%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);

        svg{
          width: 100%;
          height: 100%;
          object-fit: contain;
        }
      }

      .main-img{
        width: 100%;
        height: auto;
        padding: 17px;
        position: relative;

        img{
          width: 100%;
          height: 100%;
          object-fit: contain;
          padding: 10px;
          background-color: var(--black);
          border-top: 5px solid var(--accent);
          transition: var(--transition);

          &:hover,
          &:focus{
            transform: translateY(-10px);
          }
        }

        .price{
          position: absolute;
          top: 0;
          right: 5px;
          padding: 10px 15px;
          background-color: var(--accent);
          color: var(--white);

        }
      }

      .tarif-box{
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 17px;
        border-top: 5px solid var(--black);
        box-shadow: 0 10px 60px rgba(0, 0, 0, .07);
        padding-bottom: 17px;
        transition: var(--transition);

        .btn-wr{
          padding;: 0 17px;
          margin-left: auto;
          margin-right: auto;
          margin-top: auto;
          margin-bottom: 0;
        }
        .button-4{
          color: var(--white) !important;
          background-color: #008cff9d;
        }

        &:hover,
        &:focus{
          border-color: var(--accent);
          transform: translateY(-10px);
        }

        &:hover .tarif-name,
        &:focus .tarif-name{
          background-color: var(--black);
        }
      }

      .tarif-name{
        background-color: var(--accent);
        color: var(--white);
        font-size: 32px;
        width: 100%;
        padding: 30px 17px;
        text-align: center;
        transition: var(--transition);
        min-height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .tarif-price{
        text-align: center;
        padding: 0 17px;
      }

      .tarif-list{
        display: flex;
        flex-direction: column;
        padding: 0 17px;
      }

      .tarif-item{
        padding: 10px 0;
        border-bottom: 1px solid var(--accent);
      }

      .tarif-item:last-child{
        border-bottom: none;
      }

      .tarif-row{
        margin-top: 30px;
        padding-bottom: 17px;
      }

      .stat-row{
        padding: 17px 0;
        margin-top: 70px;
      }

      .boxStatist{
        display: flex;
        height: 100%;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 17px;
        padding: 17px;
        box-shadow: 0 10px 60px rgba(0, 0, 0, .07);
      }

      .statistic-num{
        text-align: center;
        font-weight: 700;
        font-size: 32px;
        color: var(--black);
      }

      .statistic-text{
        text-align: center;
        background-color: var(--accent);
        color: var(--white);
        font-weight: 500;
        width: 100%;
        padding: 7px 10px;
      }

      .statistic-icon{
        background-color: #e6e8ed;
        color: var(--accent);
        display: block;
        font-size: 62px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 115px;
        margin: 0 auto 0;
        position: relative;
        transition: var(--transition);
        width: 115px;
        z-index: 1;

        svg{
          width: 50px;
          height: 50px;
          object-fit: contain;
        }
      }

      .boxStatist:hover .statistic-icon,
      .boxStatist:focus .statistic-icon{
        border-radius: 100%;
        background-color: var(--accent);
        color: var(--white);
      }

      .reasons{
        position: relative;
        overflow: hidden;

        &::before{
          position: absolute;
          content: '';
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background: linear-gradient(to right, black, black);
        }

        .container{
          position: relative;
          z-index: 1;
        }
      }

      .reasons-list{
        margin-top: 17px;
        display: flex;
        flex-direction: column;
        gap: 17px;
      }

      .reasons-item{
        display: flex;
        flex-direction: row;
        align-items: center;
        color: var(--white);
        gap: 17px;
      }

      .reasons-num{
        font-size: 32px;
        font-weight: 700;
        color: var(--accent);
      }

      .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
      }

      .modal-content {
        position: relative;
        width: 80%;
        max-width: 1000px;
        border-radius: 10px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
      }

      .close-btn {
        position: absolute;
        top: 10px;
        right: 20px;
        font-size: 24px;
        cursor: pointer;
        color: var(--white);
        z-index: 3;
      }

      .video-player{
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
      }

      .btn-modal{
        background: transparent;
        border: 0.5px solid var(--accent);
        width: 100px;
        height: 100px;
        border-radius: 100%;
        color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        position: relative;
        animation: zoom-btn 3s linear infinite;

        &::before{
          position: absolute;
          content: '';
          width: 70px;
          height: 70px;
          border-radius: 100%;
          background-color: var(--accent);
        }

        &:hover,
        &:focus{
          background-color: var(--accent);
        }

        svg{
          width: 30px;
          height: 30px;
          position: relative;
        }
      }

      .video-col{
        display: flex;
        align-items: center;
        justify-content: center;
      }

      @keyframes zoom-btn{
        0% {
          transform: scale(.95)
        }

        50% {
          transform: scale(1.05)
        }

        to {
          transform: scale(.95)
        }
      }

      .pt{
        padding-top: 0;
      }

       .slider {
          width: 100%;
          overflow: hidden;
          position: relative;
          direction: ltr !important;
      }
      .slides {
          display: flex;
          width: 500%;
          height: 100%;
          transition: transform 1s ease;
          flex-direction: row;
          gap: 10px;
      }
      .slide {
          width: 100%;
          height: 100%;
          display: flex;
          text-align: center;
          box-sizing: border-box;
          flex-direction: column;
          gap: 60px;
      }

      .slide-box{
        width: 100%;
        background-color: var(--accent);
        color: var(--white);
        padding: 50px 30px;
        display: flex;
        flex-direction: column;
        gap: 17px;
        align-items: start;
        position: relative;

        &::before {
          position: absolute;
          left: 80px;
          top: 100%;
          border-right: 150px solid transparent;
          border-top: 45px solid var(--accent);
          content: "";
        }
      }

      .slide-author{
        display: flex;
        flex-direction: row;
        gap: 17px;
        align-items: center;
        padding: 0 30px;
        margin-bottom: 30px;
      }

      .author-img{
        width: 70px;
        height: 70px;
        position: relative;

        img{
          width: 100%;
          height: 100%;
          border-radius: 100%;
          overflow: hidden;
          object-fit: cover;
        }

        &::before{
          position: absolute;
          content: '';
          top: -10px;
          left: -10px;
          right: -10px;
          bottom: -10px;
          border-radius: 100%;
          background-color: transparent;
          border: 1px solid var(--black);
        }
      }

      .rating{
        display: flex;
        flex-direction: row;
        gap: 3px;
        align-items: center;
        justify-content: center;
        color: #fdc009;
      }

      .comment-text{
        text-align: start;
      }

      .com-row{
        margin-top: 30px;
      }

      .author-button{
        width: 70px;
        height: 70px;
        cursor: pointer;
        opacity: 0.5;
        transition: var(--transition);

        img{
          width: 100%;
          height: 100%;
          object-fit: cover;
          border-radius: 100%;
          overflow: hidden;
        }

        &:hover,
        &:focus{
          opacity: 1;
        }
      }

      .author-buttons{
        position: relative;
        height: 100%;

        .title{
          margin-bottom: 30px;
        }
      }

      .author-1{
        position: absolute;
        top: 10px;
        right: 10px;
        width: 90px;
        height: 90px;
      }

      .author-2{
        position: absolute;
        top: -6%;
        left: 64%;
        width: 100px;
        height: 100px;
      }

      .author-3{
        position: absolute;
        top: 10%;
        left: 10%;
        width: 70px;
        height: 70px;
      }
      .author-4{
        position: absolute;
        top: 29%;
        left: 81%;
        width: 110px;
        height: 110px;
      }
      .author-5{
        position: absolute;
        top: 26%;
        left: 0%;
        width: 100px;
        height: 100px;
      }

      .form-module{
        background: url('pics/hero-bg_Hq1.jpg');
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;
        position: relative;

        &::before{
          position: absolute;
          content: '';
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background: var(--accent);
          opacity: 0.5;
        }

        .container{
          position: relative;
          z-index: 1;
        }
      }

      .form{
        width: 100%;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        background-color: var(--black);
        color: var(--white);
        padding: 30px;
        gap: 17px;

        .button-2{
          z-index: 2;
        }
      }

      .input-user__container_part,
      .textarea-user__container_part{
        width: 100%;
        padding: 10px;
        background-color: #f2f2f2;
        border: none;
        outline: none;
        color: var(--accent);
      }

      .privacy{
        color: var(--white);
        transition: var(--transition);

        &:hover,
        &:focus{
          color: var(--accent);
        }
      }

      .form-btn{
        margin: 0 auto;
      }

      .contact{
        .title{
          margin-bottom: 30px;
        }

        .row-4{
          padding-bottom: 20px;
        }
      }

      .map{
        width: 100%;
        height: 300px;
        filter: grayscale(1);
        transition: var(--transition);

        iframe{
          width: 100%;
          height: 100%;
          border: none;
          object-fit: cover;
        }

        &:hover,
        &:focus{
          filter: grayscale(0);
        }
      }

      .contact-list{
        display: flex;
        flex-direction: column-reverse;
        gap: 17px;
      }

      .contact-item{
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        background-color: var(--white);
        padding: 30px 17px;
        border-top: 5px solid var(--accent);
        gap: 17px;
        box-shadow: 0 10px 60px rgba(0, 0, 0, .07);
        transition: var(--transition);

        a{
          color: inherit;
          word-break: break-all;
          text-align: center;
          transition: var(--transition);
          font-weight: 700;

          &:hover,
          &:focus{
            color: var(--accent);
          }
        }
      }

      .contact-adres{
        text-align: center;
        font-weight: 700;
      }

      .footer{
        background-color: var(--black);
        color: var(--white);
        padding: 48px 0;
      }

      .footer-box{
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column-reverse;
        gap: 17px;
      }

      .footer-link{
        position: relative;
        transition: var(--transition);

         &::before{
            background-color: var(--white);
            bottom: -10px;
            content: "";
            height: 2px;
            left: 50%;
            position: absolute;
            transition: all .3s ease;
            width: 0;
          }

          &:hover::before{
            left: 0;
            width: 100%;
          }


        a{
          color: var(--white);
         }
      }

      .privacy-text{
        word-break: break-all;
      }

      .reasons{
        direction: ltr !important;
      }


      @media (min-width: 576px) {
        .container {
          max-width: 540px;
        }

        .row-5{
          flex-direction: row-reverse;
        }

        .col-5{
          width: calc(50% - 17px);
        }

        .main-img{
          width: 300px;
          height: 300px;
          margin: auto;
        }
      }

      @media (max-width: 767px){
        .author-button{
          display: none;
        }

        .com-row{
          flex-direction: column !important;
        }

        .header-logo{
          width: 100%;
        }


      .header-nav{
        padding-bottom: 17px;
      }

      .banner-text{
        font-size: 24px;
      }
      }

      @media (min-width: 768px){
        .container {
          max-width: 720px;
        }

        .row-2,
        .row-3,
        .row-4{
          flex-direction: row-reverse;
        }

        .col-2,
        .col-3,
        .col-4{
          width: calc(50% - 17px);
        }

        .col-5{
          width: calc((100% / 3) - 17px);
        }

        .nav{
          flex-direction: row;
        }

        .header{
          flex-direction: row;
          flex-wrap: wrap;
        }

        .banner-box{
          padding: 120px 17px;
        }

        .au{
          .row-2{
            flex-direction: row !important;
          }

          &::before{
            position: absolute;
            content: '';
            right: -240px;
            top: -40px;
            width: 77%;
            height: 100%;
            background: url('assets/pattern.png');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            transform: scaleX(-1)
          }
        }

        .main-img{
          float: right;
        }

        .stat-num{
          font-size: 32px;
        }

        .reasons{
        &::after{
          position: absolute;
          content: '';
          top: 0;
          left: 50%;
          width: 100%;
          height: 100%;
          background: url('pics/hero-bg_Hq2.jpg');
          background-position: center;
          background-size: cover;
          background-repeat: no-repeat;
        }
      }

      .reasons-row{
        flex-direction: row;
      }

      .footer-box{
        flex-direction: row;
        flex-wrap: wrap;
      }

      .slider{
        width: 70%;
        margin: 0 auto;
      }
    }

      @media (min-width: 992px){
        .container {
          max-width: 960px;
        }

        .col-3{
          width: calc((100% / 3) - 17px);
        }

        .col-4{
          width: calc(25% - 17px);
        }

        .col-5{
          width: calc((100% / 5) - 17px);
        }

        .banner-box{
          padding: 250px 300px 250px 0;
        }

        .main-img{
          width: 400px;
          height: 500px;
        }

        .stat{
          right: 40px;
        }

        .statistic-icon{
          margin-top: -75px;
        }

        .form{
          width: 70%;
        }

        .logo-title{
          font-size: 32px;
        }

      }

      @media (min-width: 1200px){
        .container {
          max-width: 1140px;
        }

        .main-img{
          width: 500px;
          height: 600px;
        }
      }

      .button-1 {
        transition: all 0.3s ease-in-out;
        padding: 14px;
        border-radius: 50px;
        background-image: linear-gradient(135deg, #feb692 0%, var(--accent) 100%);
        box-shadow: 0 20px 30px -6px rgba(238, 103, 97, 0.5);
        outline: none;
        cursor: pointer;
        border: none;
        color: white;
        display: inline-block;
        text-align: center;

        &:hover {
          transform: translateY(3px);
          box-shadow: none;
        }
      }

      .button-2 {
        position: relative;
        padding: 10px 22px;
        border-radius: 6px;
        border: none;
        color: #fff;
        cursor: pointer;
        background-color: var(--accent);
        transition: all 0.2s ease;
        display: inline-block;
        text-align: center;

        &:before,
        &:after {
          position: absolute;
          content: "";
          width: 150%;
          left: 50%;
          height: 100%;
          transform: translateX(-50%);
          z-index: -1000;
          background-repeat: no-repeat;
        }

        &:hover:before {
          top: -70%;
          background-image: radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, transparent 20%, var(--accent) 20%, transparent 30%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, transparent 10%, var(--accent) 15%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%);
          background-size: 10% 10%, 20% 20%, 15% 15%, 20% 20%, 18% 18%, 10% 10%, 15% 15%,
                    10% 10%, 18% 18%;
          background-position: 50% 120%;
          animation: greentopBubbles 0.6s ease;
        }

        &:hover::after {
          bottom: -70%;
          background-image: radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, transparent 10%, var(--accent) 15%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%),
            radial-gradient(circle, var(--accent) 20%, transparent 20%);
          background-size: 15% 15%, 20% 20%, 18% 18%, 20% 20%, 15% 15%, 20% 20%, 18% 18%;
          background-position: 50% 0%;
          animation: greenbottomBubbles 0.6s ease;
        }
      }

      @keyframes greentopBubbles {
        0% {
          background-position: 5% 90%, 10% 90%, 10% 90%, 15% 90%, 25% 90%, 25% 90%, 40% 90%, 55% 90%, 70% 90%;
        }
        50% {
          background-position: 0% 80%, 0% 20%, 10% 40%, 20% 0%, 30% 30%, 22% 50%, 50% 50%, 65% 20%, 90% 30%;
        }
        100% {
          background-position: 0% 70%, 0% 10%, 10% 30%, 20% -10%, 30% 20%, 22% 40%, 50% 40%, 65% 10%, 90% 20%;
          background-size: 0% 0%, 0% 0%, 0% 0%, 0% 0%, 0% 0%, 0% 0%;
        }
      }

      @keyframes greenbottomBubbles {
        0% {
          background-position: 10% -10%, 30% 10%, 55% -10%, 70% -10%, 85% -10%, 70% -10%, 70% 0%;
        }
        50% {
          background-position: 0% 80%, 20% 80%, 45% 60%, 60% 100%, 75% 70%, 95% 60%, 105% 0%;
        }
        100% {
          background-position: 0% 90%, 20% 90%, 45% 70%, 60% 110%, 75% 80%, 95% 70%, 110% 10%;
          background-size: 0% 0%, 0% 0%, 0% 0%, 0% 0%, 0% 0%, 0% 0%;
        }
      }

      .button-3 {
        padding: 10px;
        margin: auto;
        align-items: center;
        border-radius: 50px;
        border: none;
        text-align: center;
        color: transparent;
        text-shadow: 0 0 0 rgb(255, 255, 255);
        font-size: 17px;
        font-weight: 500;
        text-transform: uppercase;
        text-decoration: none;
        box-sizing: border-box;
        cursor: pointer;
        transition: transform 50ms ease;
        background: linear-gradient(90deg, #fdec53, #f441a5, #b81fff, #5f03f4);
        background-size: 400%;
        animation: welcome 0.5s ease 0s 1 normal forwards;
        display: inline-block;
        text-align: center;

        &:hover {
          -webkit-box-shadow: 0px 0px 15px 0px rgba(230, 219, 67, 0.9);
          -moz-box-shadow: 0px 0px 15px 0px rgba(224, 178, 78, 0.9);
          box-shadow: 0px 0px 15px 0px rgba(212, 133, 109, 0.9);
          animation: animate 8s ease infinite;
          transition: box-shadow, 0.4s;
          border: none;
          font-size: 19px;
          transform: scale(1.05, 1.05);
          background: linear-gradient(90deg, #fdec53, #cc5e4a, #dfad41, #fdec53);
          background-size: 400%;
        }

        &:hover:before {
          filter: blur(20px);
          opacity: 1;
          animation: animate 8s linear infinite;
        }
      }

    @keyframes animate {
      0% {
        background-position: 0%;
      }
      100% {
        background-position: 400%;
      }
    }

    @keyframes spin {
      0% {
        --rotate: 0deg;
      }
      100% {
        --rotate: 360deg;
      }
    }

    .button-4 {
      padding: 10px 17px;
      text-transform: uppercase;
      border-radius: 8px;
      font-size: 17px;
      font-weight: 500;
      color: #ffffff80;
      text-shadow: none;
      background: transparent;
      cursor: pointer;
      box-shadow: transparent;
      border: 1px solid #ffffff80;
      transition: 0.5s ease;
      user-select: none;
      display: inline-block;
      text-align: center;

      &:hover,
      &:focus {
        color: #ffffff;
        background: #008cff;
        border: 1px solid #008cff;
        text-shadow: 0 0 5px #ffffff, 0 0 10px #ffffff, 0 0 20px #ffffff;
        box-shadow: 0 0 5px #008cff, 0 0 20px #008cff, 0 0 50px #008cff,
          0 0 100px #008cff;
      }
    }

    .button-5 {
      background: linear-gradient(to right, rgb(241, 225, 119),
      rgb(180, 67, 241));
      font-family: inherit;
      padding: 0.6em 1.3em;
      font-weight: 900;
      font-size: 18px;
      border: 2px solid black;
      border-radius: 0.4em;
      box-shadow: 0.1em 0.1em;
      display: inline-block;
      text-align: center;

      &:hover {
        transform: translate(-0.05em, -0.05em);
        box-shadow: 0.15em 0.15em;
      }

      &:active {
        transform: translate(0.05em, 0.05em);
        box-shadow: 0.05em 0.05em;
      }
    }
  </style>




    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const header = document.getElementById("header");
        const banner = document.getElementById("banner");

        const headerHeight = header.offsetHeight;
        banner.style.paddingTop = headerHeight + "px";

        window.addEventListener("resize", function () {
          const header = document.getElementById("header");
          const banner = document.getElementById("banner");

          const headerHeight = header.offsetHeight;
          banner.style.paddingTop = headerHeight + "px";
        });


        const reasons = document.getElementById('reasons');
        if(reasons){
          const modal = document.getElementById('videoModal');
            const openModalBtn = document.getElementById('openModalBtn');
            const closeModalBtn = document.querySelector('.close-btn');

            openModalBtn.addEventListener('click', () => {
                modal.style.display = 'block';
            });

            closeModalBtn.addEventListener('click', () => {
                modal.style.display = 'none';
            });

            window.addEventListener('click', (event) => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
          }

      });

      const statistic = document.getElementById('statistic');

      if(statistic){
          function animateCounter(targetElement, finalValue, duration) {
          let currentValue = 0;
          const increment = 50;
          const interval = duration / (finalValue / increment);
          const timer = setInterval(() => {
            currentValue += increment;
            if (currentValue >= finalValue) {
              currentValue = finalValue;
              clearInterval(timer);
            }
            targetElement.textContent = currentValue;
          }, interval);
        }

        function isElementInViewport(el) {
          const rect = el.getBoundingClientRect();
          return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
          );
        }

        function onScroll() {
          const statisticsSection = document.querySelector('.boxStatist');
          if (isElementInViewport(statisticsSection)) {
            animateCounter(document.getElementById('stat1'), 40094, 2000);
            animateCounter(document.getElementById('stat2'), 48154, 2000);
            animateCounter(document.getElementById('stat3'), 24817, 2000);
            animateCounter(document.getElementById('stat4'), 60952, 2000);
            window.removeEventListener('scroll', onScroll);
          }
        }
        window.addEventListener('scroll', onScroll);
      }

      const comments = document.getElementById('comments');
      if(comments){
         let index = 0;
        const slides = document.querySelector('.slides');

        function showSlide(idx) {
            index = idx;
            const offset = -index * 20;
            slides.style.transform = `translateX(${offset}%)`;
        }

        function showNextSlide() {
            index = (index + 1) % 4;
            showSlide(index);
        }

        document.querySelectorAll('.author-button').forEach(button => {
            button.addEventListener('click', () => {
                const idx = parseInt(button.getAttribute('data-index'));
                showSlide(idx);
            });
        });

        setInterval(showNextSlide, 5000);
        }

        if (getComputedStyle(document.body).direction === 'rtl') {
            const banners = document.getElementsByClassName('banner-box');
            for (let i = 0; i < banners.length; i++) {
                banners[i].style.paddingRight = '0';
            }
        }
    </script>
  
    

</body>
</html>
