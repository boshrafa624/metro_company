<?php
/**
 * UcenterUpload Component
 *
 * PHP version 5
 *
 * @package  Ucenter.Controller.Component
 * @version  0.2
 * @author   SyriaServ Company
 * @link	 http://www.syriaserv.org
 */
class UcenterUploadComponent extends Component
{
    var $imageExtension = array('jpg', 'jpeg', 'png', 'gif');
    
    function uploadImage($uploadedInfo, $uploadTo, $typeAllowed, $maxFileSize, $maxWidth = 5000) {
        // check if upload has successed
        if(empty($uploadedInfo['name'])){
            $result['error'] = __('يرجى اختيار الملف أو الصورة');
            return $result;  
        }
        if($uploadedInfo['error'] != 0) {
            $result['error'] = __('حدث خطأ أثناء الرفع.. يرجى اعادة المحاولة');
            return $result;
        } 
        $webpath = $uploadTo;         
        $typeAllowed =  explode(',', strtolower($typeAllowed));
        for($i=0; $i< count($typeAllowed); $i++){
            $typeAllowed[$i] = strtolower(trim($typeAllowed[$i]));
        }
        $upload_dir = str_replace("/", DS, $uploadTo);
        $max_width = $maxWidth;
        $maxFileSize = $maxFileSize*1024*1024;
        $userfile_name = $uploadedInfo['name'];
        $userfile_tmp =  $uploadedInfo["tmp_name"];
        $userfile_size = $uploadedInfo["size"];
        $extension =  $this->getFileExtension($uploadedInfo["name"]);
        $result = null;     
        // check if extension acceptaple      
        if (!in_array(strtolower($extension), $typeAllowed))
        {
            $result['error'] = __('الامتداد غير مسموح');
            return $result;
        }
        if($userfile_size > $maxFileSize) {
            $result['error'] = __('حجم الملف أكبر من الحجم المتاح.. الحجم المتاح هو').$maxFileSize;
            return $result;
        }         
        $id_unic = CakeText::uuid();
        $filename = $id_unic.'.'.$extension;
        // check if file unique in floder  
        while(file_exists($upload_dir.$filename)){
            $id_unic = CakeText::uuid();
            $filename = $id_unic.'.'.$extension;
        }
        $uploadTarget = $upload_dir.$filename; 
        move_uploaded_file($userfile_tmp, $uploadTarget );
        if (in_array(strtolower($extension), $this->imageExtension)){
            $width = $this->getWidth($uploadTarget);
            $height = $this->getHeight($uploadTarget);
            // Scale the image if it is greater than the width set above
            if ($width > $max_width){
                $scale = $max_width/$width;
                $uploaded = $this->scaleImage($uploadTarget,$width,$height,$scale);
            }
        }
        return array('imagePath' => $webpath.$filename, 'imageName' => $filename, 'imageWidth' => $this->getWidth($uploadTarget), 'imageHeight' => $this->getHeight($uploadTarget));
    }

    function scaleImage($image,$width,$height,$scale)
    {
        $newImageWidth = ceil($width * $scale);
        $newImageHeight = ceil($height * $scale);
        $newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
        $ext = strtolower(mb_substr(basename($image), strrpos(basename($image), ".") + 1));
        $source = "";
        if($ext == "png"){
            $source = imagecreatefrompng($image);
        }elseif($ext == "jpg" || $ext == "jpeg"){
            $source = imagecreatefromjpeg($image);
        }elseif($ext == "gif"){
            $source = imagecreatefromgif($image);
        }
        imagecopyresampled($newImage,$source,0,0,0,0,$newImageWidth,$newImageHeight,$width,$height);
        imagejpeg($newImage,$image,90);
        chmod($image, 0777);
        return $image;
    }
    
    function resizeImage($actualImageName, $newImageName, $uploadTo, $maxw, $maxh){
        $extension = strtolower(mb_substr(basename($actualImageName), strrpos(basename($actualImageName), ".") + 1)); 
        if (!in_array(strtolower($extension), $this->imageExtension)) {
            return $result['error'] = __('الامتداد لا يدعم عمل تغيير في الصورة');
        }
        $upload_dir =  str_replace("/", DS, $uploadTo);
        $actualImage = $upload_dir.$actualImageName;
        $width = $this->getWidth($actualImage);
        $height = $this->getHeight($actualImage);
        //calc csale:
        $scale = 0;
        if($width > $maxw){
            $scale = $maxw/$width;
        }
        if(ceil($height * $scale) > $maxh){
            $scale = $maxh/$height;
        }
        if($scale <= 0){
            if($maxw < $maxh){
                if($width > $height){
                    $scale = $maxw/$width;
                }else{
                    $scale = $maxw/$height;
                }
            }elseif($width > $height){
                $scale = $maxh/$width;
            }else{
                $scale = $maxh/$height;
            }
        }//end calc scale
        
        $newImageWidth = ceil($width * $scale);
        $newImageHeight = ceil($height * $scale);
        $newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
        $source = "";
        if($extension == "png"){
            $source = imagecreatefrompng($actualImage);
        }elseif($extension == "jpg" || $extension == "jpeg"){
            $source = imagecreatefromjpeg($actualImage);
        }elseif($extension == "gif"){
            $source = imagecreatefromgif($actualImage);
        } 
        imagecopyresampled($newImage,$source,0,0,0,0,$newImageWidth,$newImageHeight,$width,$height);  
        imagejpeg($newImage,$upload_dir.$newImageName,90);
        return array('imagePath' => $uploadTo.$newImageName, 'imageName' => $newImageName, 'imageWidth' => $newImageWidth, 'imageHeight' => $newImageHeight); 
    }
    
    function resizeImageMulti($actualImageName, $newImageName, $uploadTo, $scale_w,$scale_h){
        $extension = strtolower(mb_substr(basename($actualImageName), strrpos(basename($actualImageName), ".") + 1)); 
        if (!in_array(strtolower($extension), $this->imageExtension)){
            return $result['error'] = __('الامتداد غير مسموح');
        }
        $upload_dir =  str_replace("/", DS, $uploadTo);
        $actualImage = $upload_dir.$actualImageName;
        $width = $this->getWidth($actualImage);
        $height = $this->getHeight($actualImage);
        $newImageWidth = ceil($width * $scale_w);
        $newImageHeight = ceil($height * $scale_h);
        $newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
        $source = "";
        if($extension == "png"){
            $source = imagecreatefrompng($actualImage);
        }elseif($extension == "jpg" || $ext == "jpeg"){
            $source = imagecreatefromjpeg($actualImage);
        }elseif($extension == "gif"){
            $source = imagecreatefromgif($actualImage);
        } 
        imagecopyresampled($newImage,$source,0,0,0,0,$newImageWidth,$newImageHeight,$width,$height);  
        imagejpeg($newImage,$upload_dir.$newImageName,90);
        return array('imagePath' => $uploadTo.$newImageName, 'imageName' => $newImageName, 'imageWidth' => $newImageWidth, 'imageHeight' => $newImageHeight); 
    }
    
    function fixedResizeImage($actualImageName, $newImageName, $uploadTo, $newImageWidth, $newImageHeight){
        $extension = strtolower(mb_substr(basename($actualImageName), strrpos(basename($actualImageName), ".") + 1)); 
        if (!in_array(strtolower($extension), $this->imageExtension)){
            return $result['error'] = __('الامتداد غير مسموح');
        }
        $upload_dir =  str_replace("/", DS, $uploadTo);
        $actualImage = $upload_dir.$actualImageName;
        $width = $this->getWidth($actualImage);
        $height = $this->getHeight($actualImage);
        $newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
        $source = "";
        if($extension == "png"){
            $source = imagecreatefrompng($actualImage);
        }elseif($extension == "jpg" || $ext == "jpeg"){
            $source = imagecreatefromjpeg($actualImage);
        }elseif($extension == "gif"){
            $source = imagecreatefromgif($actualImage);
        } 
        imagecopyresampled($newImage,$source,0,0,0,0,$newImageWidth,$newImageHeight,$width,$height);  
        imagejpeg($newImage,$upload_dir.$newImageName,90);
        return array('imagePath' => $uploadTo.$newImageName, 'imageName' => $newImageName, 'imageWidth' => $newImageWidth, 'imageHeight' => $newImageHeight); 
    }    
    
    

    function resizeThumbnailImage($thumb_image_name, $image, $width, $height, $start_width, $start_height, $scale)
    {
        $newImageWidth = ceil($width * $scale);
        $newImageHeight = ceil($height * $scale);
        $newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
        $ext = strtolower(mb_substr(basename($image), strrpos(basename($image), ".") + 1));
        $source = "";
        if($ext == "png"){
            $source = imagecreatefrompng($image);
        }elseif($ext == "jpg" || $ext == "jpeg"){
            $source = imagecreatefromjpeg($image);
        }elseif($ext == "gif"){
            $source = imagecreatefromgif($image);
        }
        imagecopyresampled($newImage,$source,0,0,$start_width,$start_height,$newImageWidth,$newImageHeight,$width,$height);
        imagejpeg($newImage,$thumb_image_name,90);
        chmod($thumb_image_name, 0777);
        return $thumb_image_name;
    }

    function cropImage($thumb_width, $x1, $y1, $x2, $y2, $w, $h, $thumbLocation, $imageLocation)
    {
        $scale = $thumb_width/$w;
        $cropped = $this->resizeThumbnailImage(str_replace("/", DS,$thumbLocation),str_replace("/", DS,$imageLocation),$w,$h,$x1,$y1,$scale);
        return $cropped;
    }

    function getFileExtension($str)
    {
        $str = explode(".", $str);
        return end($str);
    }
    
    function getHeight($image)
    {
        $sizes = getimagesize($image);
        $height = $sizes[1];
        return $height;
    }

    function getWidth($image)
    {
        $sizes = getimagesize($image);
        $width = $sizes[0];
        return $width;
    }    
}
?>