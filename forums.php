<?php
// forums.php - Combined CSS and HTML in a single PHP file
?>
<!doctype html>
<html lang="en">
<head>
    <title>Team Project Forums</title>
    <style>
        /* CSS content from forums (1).css */
        html ,body{
            height:100%;
            overflow: auto;   
        }
        body{
            background-color: white;
            margin:0;
            padding:0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        #logo{
            height: 30px;
            width: auto;
            vertical-align: middle;
            float:left;
            border-radius: 10px;
            padding-top: 3px;
        }
        #top-div {
            background-color: white;
            padding: 50px;
            width:auto;
            font-size: xx-large;
            text-align: center;
        }

        .top-div-title {
            font-size: 32px;
            font-weight: 700;
            margin: 0 0 16px 0;
            color: #1a1a1a;
        }

        .forum-live-info-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 8px;
        }

        .info-card{
            background: #F0F7F7;
            border: 1px solid goldenrod;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .value {
            font-size: 24px;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 4px;
        }

        .live-info{
            font-size: 12px;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        /* James nav bar*/
        .navbar {
            background-color: #cad0cf;
            border-bottom: 3px solid #FFD700;
        }

        .navbar-brand {
            font-weight: 700;
            color: white;
            font-size: 20.8px;
            padding: 8px 0;
        }

        .navbar-brand img {
            height: 40px;
            width: auto;
            transition: opacity 0.2s;
        }

        .navbar-brand:hover img {
            opacity: 0.8;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 600;
            padding: 8px 16px ;
            font-size: 14px;
        }

        .nav-link:hover, .nav-link.active {
            color: #FFD700;
        }

        .user-role-badge {
            background-color: #daa520;
            color: #1a1a1a;
            padding: 5.6px 13.6px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            margin-right: 16px;
        }

        .btn-outline-light {
            font-weight: 600;
            border-radius: 8px;
            padding: 6.4px 16px;
            transition: all 0.2s;
        }

        .btn-outline-light:hover {
            background-color: #FFD700;
            border-color: #FFD700;
            color: #1a1a1a;
        }

        /* Basic layout to emulate Bootstrap navbar structure */
        .navbar {
            display: flex;
            align-items: center;
            padding: 0 16px;
        }
        .navbar .container-fluid {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            justify-content: space-between;
        }
        .collapse.navbar-collapse {
            display: flex !important;
            justify-content: flex-end;
        }
        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .nav-item { display: block; }
        .navbar-text { color: rgba(255,255,255,0.9); }
        .navbar-toggler { display: none; }

       
        .btn {
            display: inline-block;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.7);
            color: rgba(255,255,255,0.9);
            background: transparent;
            text-decoration: none;
        }
        .btn-sm { font-size: 14px; padding: 4px 9.6px; }
        .ms-2 { margin-left: 8px; }
        .ms-auto { margin-left: auto; }
        .align-items-center { align-items: center; }


        #create-forum-btn {
            margin:20px;
            padding:20px;
            font-size: large;
            background-color:goldenrod ; 
            color: white;
            border-radius: 5px;
            cursor: pointer;  
            border: whitesmoke;
            transition:0.3s;
        }
        #create-forum-btn:hover {
            background-color: gold;
            transform: translateY(-4px);
            transition: 0.3s;
        }


        footer{
            background-color: gray;
            padding:25px;
            text-align: center;
            font-size: medium;
            width:100%
        }

        main{
            display: flex;
            flex-direction: row;
            gap: 5%;
            width: 100%;
        }

        .forum-posts{
            padding: 30px;
            margin-top: 20px;
            border-radius: 12px;
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 15px;
            min-height: 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        #left-main{
            background-color:#f0f7f7;
            flex:0.2;  /* 0.2/1 */
            text-align: center;
            border: 1px solid lightgray;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        #right-main{
            background-color: #f0f7f7;
            flex:0.8;   /* 0.8/1 */
            text-align: center;
            margin-right: 5%;
            border: 1px solid lightgray;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .forum-posts{
           
            padding: 30px;
            margin-top: 20px;
            border-radius: 12px;
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 15px;
            
            
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        #first-post, #second-post, #third-post {
            background-color: white;
            min-height: 110px; /* keep a minimum but allow growth */
            padding: 15px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.10);
            transition: 0.5s;
            font-size: x-large;
        }

        #first-post:hover, #second-post:hover, #third-post:hover {
            background-color: #f8f8f8;
            cursor: pointer;
            transition: 0.75s;
            transform: translateY(-4px);
            cursor:default;
        }

        #search-bar {
            width: 80%;
            padding: 10px;
            
            border: black solid 2px;
            border-radius: 5px;
            font-size: medium;
            transition: 0.3s;
        }
        #search-bar:focus {    
            border-color: darkgray;
            transition: 0.5s;
        }
        .search-icon {
            position: relative;
            color: gray;
            font-size: 28px;                     
            vertical-align: middle;
        
        }
        .comment-icon {
            position: relative;
            color: goldenrod;
            padding:7px;
            vertical-align: middle;
            cursor: pointer;
            transform: translateY(4px); 
        
        }
        .read-more-btn {
            margin-top: 10px;
            padding: 10px 15px;
            font-size: medium;
            background-color: goldenrod ; 
            color: white;
            border-radius: 5px;
            cursor: pointer;  
            border: whitesmoke;
            transition:0.3s;
            vertical-align: middle;
        }

        .add-icon {
            position: relative;
            color: white;
            font-size: 20px;                    
            vertical-align: middle;
            margin-left: 5px;
            cursor: pointer;
        
        }
        #post-description{
            text-decoration: none;
            font-size: large;
            color: darkgray;
            padding: 25px;
        }
        #post-details{
            text-decoration: none;
            font-size: small;
            color: gray;
            padding: 0 25px 25px 25px;
        }


        .topic-tags{
            display: flex;
            flex-direction: column;     
            gap: 10px;
            align-items: stretch;       /*a*/
            margin: 0;
            padding: 4px 12px 12px 12px;
        }

        .tag{
            display: inline-flex;  /*a*/
            align-items: center;
            justify-content: flex-start; 
            width: 100%;                 
            gap: 10px;
            padding: 10px 14px;
            background: #ffffff;
            border-radius: 9999px;
            font-size: 18px;
            color: #111827;
            border: 1px solid rgba(0,0,0,0.12);
            box-shadow: 0 1px 2px rgba(0,0,0,0.06);
            transition: background-color 0.3s , box-shadow 0.3s , transform 0.2s;
            cursor: pointer;
        }

        .tag-icon{
            margin-right: 2px;
            font-size: 20px;
            line-height: 1;
            color: goldenrod;
        }
        .tag:hover {
            background-color: #f8fafc;
            box-shadow: 0 4px 10px rgba(0,0,0,0.10);
            transform: translateY(-2px);
        }

        .tag:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(0,0,0,0.10);
        }

        .tag:focus-visible {
            outline: 3px solid rgba(218,165,32,0.45);
            outline-offset: 2px;
        }

        .tag-under-post{
            display: inline-flex;  /*a*/
            align-items: center;
            justify-content: flex-start; 
            gap: 6px;
            padding: 6px 10px;
            background: #f1f5f9;
            border-radius: 9999px;
            font-size: 12px;
            color: #0f172a;
            border: 1px solid rgba(0,0,0,0.10);
            margin: 6px 8px 0 0;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            vertical-align: middle;
            cursor: default;
        }
    </style>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src=file:///Users/lukaslopetaitis/Desktop/make%20it%20all%20logo%203.png alt="Make-It-All Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Forums</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">To do List</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text">
                            <span class="user-role-badge">Manager</span>
                            John Smith
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="btn btn-outline-light btn-sm ms-2">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
  
  <div id="top-div">
    <h1 class="top-div-title">Welcome to the Forums!</h1>
      <div class="forum-live-info-cards">
           <div class="info-card">
              <div class="value">128</div>
              <div class="live-info">Total Topics</div>
            </div>
            <div class="info-card">
                <div class="value">564</div>
                <div class="live-info">Total Posts</div>
            </div>
            <div class="info-card">
                <div class="value">23</div>
                <div class="live-info">Users Online</div>
            </div>
        </div>
    </div>
    <main>
      <div id="left-main">                <!-- left div-->
        <button id="create-forum-btn">
            Create New discussion
            <i class="material-icons add-icon" title="Click to start">post_add</i>
        </button>

        <h3>Discussion Topics</h3>

        <!-- cleaned up topic tags inside left-main -->
        <div class="topic-tags">
            <button class="tag" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Customer Support</span></button>
            <button class="tag" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Help & Support</span></button>
            <button class="tag" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Important</span></button>
            <button class="tag" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Technical</span></button>
            <button class="tag" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Off-topic</span></button>
        </div>

      </div>
      <div id="right-main"> <!-- Right div-->
        <h2>Start chatting!</h2>
        <p>Select a topic from the left to view or participate in discussions or search.</p>
        
        
        <input type="text" id="search-bar" placeholder="Search forums...">
        <i class="material-icons search-icon" style="font-size:xx-large;">search</i>
        <div class="forum-posts">
          <div id="first-post" >How do I make a good looking website? 
            
            <div id="post-details">Date posted: 12/04/2024 | Posted by: IloveDogs123</div>
            <div id="post-description">I have a problem with creating good websites because i dont have any skill at it and i want to improve anyone got any ideas how i can do this?</div>
            <button class = "read-more-btn">See post</button> 
            <i class="material-icons comment-icon" title="Click to add comment" style="font-size:40px;">comment</i>
            <button class="tag-under-post" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Customer Support</span></button>
            <button class="tag-under-post" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Technical</span></button>
            <button class="tag-under-post" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Help & Support</span></button>
            <button class="tag-under-post" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Important</span></button><!-- inside  -->
        </div>
          <div id="second-post">Is the earth flat?
            <div id="post-details">Date posted: 12/04/2021 | Posted by: Lukas123</div>
            <div id="post-description">People have been telling me that cows speak , pigs fly and now im wondering if the earth is flat aswell im really curious what are your guys ideas?</div>
            <button class = "read-more-btn">See post</button>
            <i class="material-icons comment-icon" title="Click to add comment" style="font-size:40px;">comment</i>
            <button class="tag-under-post" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Customer Support</span></button>
            <button class="tag-under-post" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Off-topic</span></button>
        </div>
          <div id="third-post">Random waffle 
            <div id="post-details">Date posted: 12/04/2020 | Posted by: xx_coolguy_xx</div>
            <div id="post-description">At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio. Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet ut et voluptates repudiandae sint et molestiae non recusandae. Itaque earum rerum hic tenetur a sapiente delectus, ut aut reiciendis voluptatibus maiores alias consequatur aut perferendis doloribus asperiores repellat.</div>
            <button class = "read-more-btn">See post</button>
            <i class="material-icons comment-icon" title="Click to add comment" style="font-size:40px;">comment</i>
            <button class="tag-under-post" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Off-topic</span></button>
            <button class="tag-under-post" type="button"><i class="material-icons tag-icon">tag</i><span class="tag-label">Important</span></button>
        </div><!-- just filler will use database to load , change this later  -->
        </div>
        
      </div>
    </main>
    

    <!--<footer>
        <p> &copy; All copyrights reserved team 21</p>
    </footer>
-->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
 <script src="forums.js"></script>
</body>
</html>
