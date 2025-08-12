<?php
session_start();
include("../common/db.php");

if (isset($_POST['signup'])) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';

    if ($username && $email && $password && $address) {
        $user = $conn->prepare("Insert into `users`
(`id`,`username`,`email`,`password`,`address`)
values(NULL,?,?,?,?);");
        $user->bind_param("ssss", $username, $email, $password, $address);
        $result = $user->execute();
        $insert_id = $conn->insert_id;
        if ($result) {
            $_SESSION["user"] = ["username" => $username, "email" => $email, "user_id" => $insert_id];
            header("location: /discuss");
        } else {
            echo "New user not registered";
        }
    } else {
        echo "All fields are required.";
    }

} else if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $username = "";
    $user_id = 0;

    $query = "select * from users where email='$email' and password='$password'";
    $result = $conn->query($query);
    if ($result->num_rows == 1) {

        foreach ($result as $row) {

            $username = $row['username'];
            $user_id = $row['id'];
        }

        $_SESSION["user"] = ["username" => $username, "email" => $email, "user_id" => $user_id];
        header("location: /discuss");
    } else {
        echo "New user not registered";
    }

} else if (isset($_GET['logout'])) {
    session_unset();
    header("location: /discuss");

} else if (isset($_POST["ask"])) {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $category_id = isset($_POST['category']) ? trim($_POST['category']) : '';
    $user_id = isset($_SESSION['user']['user_id']) ? $_SESSION['user']['user_id'] : null;

    if ($title && $description && $category_id && $user_id) {
        $question = $conn->prepare("Insert into `questions`
(`id`,`title`,`description`,`category_id`,`user_id`)
values(NULL,?,?,?,?);");
        $question->bind_param("sssi", $title, $description, $category_id, $user_id);
        $result = $question->execute();
        if ($result) {
            header("location: /discuss");
        } else {
            echo "Question is not added to website";
        }
    } else {
        echo "All fields are required and you must be logged in.";
    }


} else if (isset($_POST["answer"])) {
    $answer = isset($_POST['answer']) ? trim($_POST['answer']) : '';
    $question_id = isset($_POST['question_id']) ? trim($_POST['question_id']) : '';
    $user_id = isset($_SESSION['user']['user_id']) ? $_SESSION['user']['user_id'] : null;

    if ($answer && $question_id && $user_id) {
        $query = $conn->prepare("Insert into `answers`
(`id`,`answer`,`question_id`,`user_id`)
values(NULL,?,?,?);");
        $query->bind_param("sii", $answer, $question_id, $user_id);
        $result = $query->execute();
        if ($result) {
            header("location: /discuss?q-id=$question_id");
        } else {
            echo "Answer is not submitted";
        }
    } else {
        echo "All fields are required and you must be logged in.";
    }

}else if (isset($_GET["delete"])) {
    echo $qid= $_GET["delete"];
     $query= $conn->prepare("delete from questions where id =$qid");
     $result = $query->execute();
     if($result){
        header("location: /discuss");
     }else {
        echo "Question not deleted";
     }
}
?>