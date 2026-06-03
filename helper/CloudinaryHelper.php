<?php

class CloudinaryHelper {
    /**
     * Tạo URL ảnh đã tối ưu hóa
     */
    public static function getImageUrl($publicId) {
        if (empty($publicId)) return "path/to/default-image.jpg";

        $cloudName = $_ENV['CLOUDINARY_CLOUD_NAME'];
        $transformations = "f_auto,q_auto";
        return "https://res.cloudinary.com/" . $cloudName . "/image/upload/{$transformations}/{$publicId}";
    }

    /**
     * Tạo URL video đã tối ưu hóa cho streaming
     */
    public static function getVideoUrl($publicId) {
        if (empty($publicId)) return "";

        $cloudName = $_ENV['CLOUDINARY_CLOUD_NAME'];
        // vc_auto: tự chọn codec, f_auto: chọn định dạng (mp4/webm...)
        $transformations = "f_auto,q_auto,vc_auto";
        return "https://res.cloudinary.com/" . $cloudName . "/video/upload/{$transformations}/{$publicId}";
    }

    public static function uploadResource($tmpFilePath, $movieName, $resourceType = "image"){
        try{
            $uploadApi = new \Cloudinary\Api\Upload\UploadApi();
            $folderPath = 'web_phim/' . $movieName; //thư mục lưu tài nguyên 
            $result = $uploadApi->upload($tmpFilePath, [
                'resource_type' => $resourceType
            ]);
            return ['status' => true, 'public_id' => $result['public_id']];
        }catch(Exception $e){
            return ['status'  => false,'message' => $e->getMessage()];
        }
    }
}