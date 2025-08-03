<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php include "include/header.php"; ?>

    <form class="contactform" action="https://formspree.io/f/xwpedpvj" method="POST">
        <p class="comment-form-author">
            <label for="author">Name <span class="required">*</span></label>
            <input type="text" required="required" size="30" value="" name="name">
        </p>
        <p class="comment-form-email">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" required="required" aria-required="true" value="" name="email">
        </p>
        <p class="comment-form-url">
            <label for="phone">Phone</label>
            <input type="text" name="phone">
        </p>
        <p class="comment-form-url">
            <label for="subject">Subject</label>
            <input type="text" name="subject">
        </p>
        <p class="comment-form-comment">
            <label for="comment">Comment/Suggestion/Request for Information:</label>
            <textarea required="required" aria-required="true" rows="8" cols="45" name="comment"></textarea>
        </p>
        <p class="form-submit">
            <input type="submit" value="Send Message" class="mu-post-btn" name="submit">
        </p>
    </form>
    <?php include "include/footer.php"; ?>