<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
  
        <title>Implement Social Share Button in Laravel - ItSolutionStuff.com</title>
          
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
        <style>
            .social-btn-sp #social-links {
                margin: 0 auto;
                max-width: 500px;
            }
            .social-btn-sp #social-links ul li {
                display: inline-block;
            }          
            .social-btn-sp #social-links ul li a {
                padding: 15px 17px;
                border: 1px solid #ccc;
                margin: 1px;
                font-size: 20px;
                color: #2b835a;
                border-radius: 40px;
                margin-right: 10px;
                transition: all .3s ease;
            }
            
            .social-btn-sp #social-links ul li a:hover {
                color: #fff;
                background: #2b835a;
                border: 1px solid transparent;
            }
            table #social-links{
                display: inline-table;
            }
            table #social-links ul li{
                display: inline;
            }
        </style>
  
    </head>
    <body>
        <div class="container mt-4">
            <h2 class="mb-5 text-center">Laravel Social Share Buttons Example - ItSolutionStuff.com</h2>
  
            <div class="social-btn-sp">
                {!! $shareButtons !!}
            </div>
  
            <table class="table">
                <tr>
                    <th>List Of Posts</th>
                </tr>
                    <tr>
                        <td>
                            {!! Share::page(url('/post/'. '8987766'))->facebook()->twitter()->whatsapp() !!}
                        </td>
                    </tr>
            </table>
        </div>
    </body>
</html>