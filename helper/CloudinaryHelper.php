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

    public static function uploadResource($tmpFilePath, $resourceType = "image"){
        try{
            $uploadApi = new \Cloudinary\Api\Upload\UploadApi();

            $result = $uploadApi->upload($tmpFilePath, [
                'resource_type' => $resourceType
            ]);
            return ['status' => true, 'public_id' => $result['public_id']];
        }catch(Exception $e){
            return ['status'  => false,'message' => $e->getMessage()];
        }
    }

    public static function deleteResource($publicID, $resourceType = 'image'){
        try{
            $uploadApi = new \Cloudinary\Api\Upload\UploadApi();

            $result = $uploadApi->destroy($publicID, [
                'resource_type' => $resourceType,
                'invalidate'    => true //xóa cả bản sao lưu
            ]);
            // Nếu thành công, $result['result'] sẽ trả về chuỗi 'ok'
            if (isset($result['result']) && $result['result'] === 'ok') {
                return [
                    'status' => true,
                    'message' => 'Xóa tài nguyên trên Cloudinary thành công!'
                ];
            }
            return [
                'status' => false,
                'message' => 'Không tìm thấy file hoặc file đã bị xóa trước đó.'
            ];
        }catch(Exception $e){
            return ['status'  => false,'message' => $e->getMessage()];
        }
    }
    public static function checkUrlAvailability($url) { //chỉ kiểm tra URL có tồn tại ko, sử dụng cơ chế gửi request HEAD bằng cURL trong PHP
        if (empty($url)) return false;

        $ch = curl_init($url);
        // Cấu hình cURL chỉ lấy Header, không tải nội dung file
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Timeout sau 5 giây nếu mất mạng
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true); // Bỏ qua check SSL trên localhost XAMPP

        curl_exec($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Tài nguyên hoàn toàn khả dụng
        return $statusCode >= 200 && $statusCode < 400;
    }
}