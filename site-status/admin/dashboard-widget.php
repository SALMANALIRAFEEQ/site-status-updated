<?php

/** Displaying number of users */
add_action("wp_dashboard_setup","user_count_dashboard_widget");/** adding a hook here */

function user_count_dashboard_widget(){
    wp_add_dashboard_widget( /** forgot to add this before and then added ; in parameters, i am an idiot ;) */
     "user_count_widget", /** identifier for wordpress */
     "Registered users", /** will apear in top (hope so) */
     "user_count_widget_display" /** function to do the logic  call back function*/
    ); /** who forgets ; :) */
}

function user_count_widget_display(){ /** self explanatory? */
   $user_count = count_users();
    $total_users = isset($user_count['total_users']) ? $user_count['total_users'] : 0;/** no idea what this line does but it works :) */

   /** please work :< */
   echo "Total users: " . $total_users;


/** display arry 
    echo '<pre>';
    print_r($user_count); // see exactly what count_users() returns
    echo '</pre>'; */
}

/** display number of comments */

add_action("wp_dashboard_setup","comment_display_dashboard_widget");

function comment_display_dashboard_widget(){
    wp_add_dashboard_widget(
       "comment_display_widget",
       "Recent Comments",
       "display_recent_comments"
    );
}

function display_recent_comments(){
    $args = array(
        "number" => 5,
        "status" => "all"
    );
$comments = get_comments($args);

if(!empty($comments)){
    echo "<ul>";
    foreach($comments as $comment){
        echo "<li>";
        echo "<strong>" . esc_html($comment -> comment_author) . "</strong>";
        $contet = wp_trim_words(esc_html($comment -> comment_content), 15, "...");
        echo " " . esc_html($contet);
        echo "</li>";
    }
    echo "</ul>";
} else {
    echo "NO comments found!";
}
}
/** Getting Number of Posts */
add_action("wp_dashboard_setup","display_posts_dashboard_widget");

function display_posts_dashboard_widget(){
    wp_add_dashboard_widget(
        "post_display_widget",
        "Number of Published Posts",
        "display_published_posts"
    );
    
}
function display_published_posts(){
    $post_number = wp_count_posts();
echo "Total Published Posts: " . $post_number->publish;
}