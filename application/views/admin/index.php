<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<?php include_once 'includes/head.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<style> html * { font-family:'Montserrat' } </style>
<div class="wrapper">

  <?php include_once 'includes/header.php'; ?>
<!-- Left side column. contains the logo and sidebar -->
  <?php include_once 'includes/side_menu.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  
 <?php if($sub_pages == '') { $this->view('admin/pages/content'); } else {
 $this->view('admin/pages/'.$sub_pages); } ?>
  <!-- /.content-wrapper -->
  <?php include_once 'includes/footer.php'; ?>
</div>
<!-- ./wrapper -->
<?php  include_once 'includes/js_files.php'; ?>
<script>

function AddReadMore() {
    //This limit you can set after how much characters you want to show Read More.
    var carLmt = 280;
    // Text to show when text is collapsed
    var readMoreTxt = " ... Read More";
    // Text to show when text is expanded
    var readLessTxt = " Read Less";


    //Traverse all selectors with this class and manupulate HTML part to show Read More
    $(".addReadMore").each(function() {
        if ($(this).find(".firstSec").length)
            return;

        var allstr = $(this).text();
        if (allstr.length > carLmt) {
            var firstSet = allstr.substring(0, carLmt);
            var secdHalf = allstr.substring(carLmt, allstr.length);
            var strtoadd = firstSet + "<span class='SecSec'>" + secdHalf + "</span><span class='readMore'  title='Click to Show More'>" + readMoreTxt + "</span><span class='readLess' title='Click to Show Less'>" + readLessTxt + "</span>";
            $(this).html(strtoadd);
        }

    });
    //Read More and Read Less Click Event binding
    $(document).on("click", ".readMore,.readLess", function() {
        $(this).closest(".addReadMore").toggleClass("showlesscontent showmorecontent");
    });
}
$(function() {
    //Calling function after Page Load
    AddReadMore();
});

</script>
</body>
</html>