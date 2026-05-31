<!DOCTYPE html>
<html>
<head>
    <title>pokeb</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="icon" type="image/png" href="book.ico"/>
    <link rel="stylesheet" type="text/css" href="style.css?v=2">
</head>
<body>
    <div class="typing">
        <h1>Welcome <button class="smile">:)</button></h1>
    </div>
    <br>
    <form class="form" action="terima.php" method="post">                         
        <br>
	<br>
	<textarea rows="2" cols="30" name="title" placeholder="title"></textarea><br/>
        <center>
            <textarea rows="8" cols="40" name="content" placeholder="content" required oninvalid="this.setCustomValidity('fuck, gada isinya.')" oninput="setCustomValidity('')"></textarea><br/> 
        </center>
        <br>
        <input type="submit" value="write"> &rarr;
        <input type="reset" value="reset"> &ensp;
        <a class="but" href="open.php" target="_blank"><&middot;><b> open &ensp; </b></a>                                                                    
    </form> 
</body>
</html>
