<link rel="stylesheet" href="{{ asset('2023/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('2023/font-awesome/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('2023/font-awesome/css/v4-shims.min.css') }}">
<link rel="stylesheet" href="{{ asset('2023/css/reg2023.css') }}">
<link rel="stylesheet" href="{{ asset('2023/css/responsive.css') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Gantari:wght@300&family=Yanone+Kaffeesatz:wght@200;300&display=swap" rel="stylesheet">
<!--other included css-->


<style>
/*special css for congrats card*/
#card {
    position: relative;
    width: 520px;
    display: block;
    box-shadow: 0px 1px 16px 0 rgb(0 0 0 / 30%);
    margin: 40px auto;
    text-align: center;
    border-radius: 8px;
}
#checkmark {
    font-weight: lighter;
    fill: #fff;
    margin: -3.5em auto auto 90px;
}
svg {
    overflow: hidden;
    vertical-align: middle;
}
#status {
    font-weight: lighter;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 1em;
    margin-top: -0.2em;
    margin-bottom: 0;
}
#upper-side {
    padding: 2em;
    background-color: #8BC34A;
    display: block;
    color: #fff;
    border-top-right-radius: 8px;
    border-top-left-radius: 8px;
}
#lower-side {
    padding: 2em 2em 5em 2em;
    background: #f5f5f5;
    display: block;
    border-bottom-right-radius: 8px;
    border-bottom-left-radius: 8px;
}
#message {
    margin-top: -0.5em;
    color: #757575;
    letter-spacing: 1px;
}
#contBtn {
    position: relative;
    top: 1.5em;
    text-decoration: none;
    background: #8bc34a;
    color: #fff;
    margin: auto;
    padding: 0.8em 3em;
    -webkit-box-shadow: 0px 15px 30px rgb(50 50 50 / 21%);
    -moz-box-shadow: 0px 15px 30px rgba(50, 50, 50, 0.21);
    box-shadow: 0px 15px 30px rgb(50 50 50 / 21%);
    border-radius: 25px;
    -webkit-transition: all .4s ease;
    -moz-transition: all .4s ease;
    -o-transition: all .4s ease;
    transition: all .4s ease;
}
    .social-media{
		background: green;
		margin-top: -10px;
		padding: 3px;
		display: flex;
		justify-content: flex-end;
		padding-right: 30px;
	}
	.social-media i{
		color: #fff;
		font-size: 14px;
		margin-left: 35px;
	}
	.button1 {
		background-color: #4CAF50; /* Green */
		border: none;
		color: white;
		padding: 15px 32px;
		text-align: center;
		text-decoration: none;
		display: inline-block;
		font-size: 16px;
		margin: 4px 2px;
		cursor: pointer;
		-webkit-transition-duration: 0.4s; /* Safari */
		transition-duration: 0.4s;
		}

		.button2 {
		box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.19);
		}

		.button3:hover {
		box-shadow: 0 12px 16px 0 rgba(0,0,0,0.24),0 17px 50px 0 rgba(0,0,0,0.19);
		text-decoration: none;
		color: white;
		text-transform: uppercase;
		}

		.step-up {
			cursor: pointer;
		}

		.step-up:hover {
			box-shadow: 0 12px 16px 0 rgba(0,0,0,0.24),0 17px 50px 0 rgba(0,0,0,0.19);

		}
		
		
    	.pos-rl{
    	    position: relative !important;
    	}
    	
    	
    	.backBtn{
    	    padding: 13px 25px;
    	    background: #cc0505;
    	    border: 0px;
    	    margin-bottom: 5px;
    	    margin-right: 10px;
    	    margin-left: 10px;
    	    color: #fff;
    	    border-radius: 5px;
    	}
    	.backBtn:hover{
    	    text-decoration: none !important;
    	    color: #fff !important;
    	}
    	.required_txt{
    	    font-weight: bold !important;
    	    color: red !important;
    	}
</style>