<?php
include 'global-functions.php';
//upload.php
if(isset($_POST["image"]))
{
	$data = $_POST["image"];
	$idimg = $_POST["ID"];
	$image_array_1 = explode(";", $data);

	$image_array_2 = explode(",", $image_array_1[1]);

	$data = base64_decode($image_array_2[1]);

	$imageName = time() . '.jpg';

	file_put_contents('uploads/blog-images/'.$imageName, $data);

	echo '
	<img src="uploads/blog-images/'.$imageName.' "style="max-width:170px;" />
	<div class="btn new">
	<button type="button" class="btn btn-copy" onclick="getcopy(\'blog-images/'.$imageName.'\', this);">Copy</button>
	</div>';

}

?>
<script>
$('#profile_images<?=$idimg; ?>').val('blog-images/<?=$imageName; ?>');
$('#copy-main<?=$idimg; ?>').remove();
</script>