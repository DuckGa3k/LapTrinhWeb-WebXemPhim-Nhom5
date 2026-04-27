<?php
    //cách lấy link ảnh và video từ cloudinary, mn phải dùng phương pháp này vì url sẽ ko được lưu trong csdl
    require_once(_DIR_ROOT . "/helper/CloudinaryHelper.php"); //bắt buộc require file này
    class test extends Controller{
        public function index(){
            //truyền public id vào
            $image_public_id = "poster_vltghm";
            $video_public_id = "1_q93cg4";
            echo "URL cho ảnh: <a href='" . CloudinaryHelper::getImageUrl($image_public_id) . "' target='_blank'>". CloudinaryHelper::getImageUrl($image_public_id) ."</a><br>"; 
            echo "URL cho video: <a href='" . CloudinaryHelper::getVideoUrl($video_public_id) . "' target='_blank'>". CloudinaryHelper::getVideoUrl($video_public_id) ."</a><br>"; 
        }
    }
