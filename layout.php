<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layout</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: fira code;
            border-radius: 0 25px 0 25px;
            color: lightcyan;
        }
        .wrapper-div{
            width: 60%;
            min-height: 400px;
            margin: auto;
            border: 1px solid lightblue;
            background-color: cyan;
        }
        .logo-div{
            width: 100%;
            min-height: 30px;
            background-color: gray;
            padding-left: 2px;
        }
        .nav-div{
            width: 100%;
            min-height: 40px;
            background-color: gray;
            line-height: 40px;
            text-align: center;
            margin-top: 10px;
        }
        .header{
            width: 100%;
            min-height: 60px;
            background-color: gray;
            line-height: 60px;
            text-align: center;
            margin-top: 10px;
        }
        .main{
            width: 100%;
            min-height: 100px;
            background-color: lightgray;
            line-height: 100px;
            text-align: center;
            margin-top: 10px;
        }
        .content{
            width: 30%;
            min-height: 100px;
            background-color: darkcyan;
            text-align: center;
            float: left;
        }
        .text{
            width: 65%;
            min-height: 100px;
            background-color: darkcyan;
            text-align: center;
            float: right;
        }
        #clearfixed{
            display: block;
            content: "";
            clear: both;
        }
        .body-div{
            width: 100%;
            min-height: 100px;
            background-color: gray;
            line-height: 100px;
            text-align: center;
            margin-top: 10px;
        }
        .footer{
            width: 100%;
            min-height: 20px;
            background-color: gray;
            line-height: 20px;
            text-align: center;
            margin-top: 10px;  
        }
    </style>
</head>
<body>
    <div class= "wrapper-div">
        <div class="logo-div">
            Logo
        </div>
        <div class="nav-div">
            Navigation 
        </div>
        <div class="header">
            Header
        </div>
        <div class="main">
            <div class="content">
                Content
            </div>
            <div class="text">
                Text Area
            </div>
        </div>
        <div class="body-div">
                Body Area
            </div>
            <div class="footer">
                Footer
            </div>
    </div>
</body>
</html>