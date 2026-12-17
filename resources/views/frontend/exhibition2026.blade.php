@extends("layouts.frontend2023")
@section("local_css")
<style>
    .main-image-txt::before {
        height: 30px;
        width: 30px;
        top: -30px;
    }
    .main-image-txt {
        font-size: 45px;
    }
    .packages-box {
        padding: 50px 100px;
    }
    .floorplan-embed {
        width: min(1120px, calc(100% - 32px));
        margin: 40px auto 60px;
    }
    .floorplan-embed .fbo-embed,
    .floorplan-embed iframe {
        display: block;
        width: 100% !important;
        max-width: 100%;
    }
    @media (max-width: 576px) {
        .main-image-txt {
            font-size: 36px;
        }
        .floorplan-embed {
            width: calc(100% - 20px);
            margin: 24px auto 40px;
        }
    }
</style>
@endsection

@section("content")
<section class="img-display-holder" style="background-image: url({{ asset('2023/img/about-top-banner.png')}});height:200px">
    <div class="overlay-img-display">
        <h1 class="main-image-txt unselectable-txt">Exhibition</h1>
    </div>
</section>

<div class="floorplan-embed">
    <a href="https://online.flippingbook.com/view/134137475/" class="fbo-embed" data-fbo-id="4042c9300f" data-fbo-ratio="3:2" data-fbo-lightbox="yes" data-fbo-width="100%" data-fbo-height="auto" data-fbo-version="1">NIES 2026 floorplan C</a>
</div>
<script async defer src="https://online.flippingbook.com/EmbedScriptUrl.aspx?m=redir&hid=134137475"></script>

@endsection
