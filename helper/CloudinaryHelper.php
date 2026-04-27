<?php

class CloudinaryHelper {
    /**
     * Tạo URL ảnh đã tối ưu hóa
     */
    public static function getImageUrl($publicId, $width = null, $height = null, $crop = 'fill') {
        if (empty($publicId)) return "path/to/default-image.jpg";

        $cloudName = $_ENV['CLOUDINARY_CLOUD_NAME'];
        $transformations = "f_auto,q_auto";
        if ($width) $transformations .= ",w_$width";
        if ($height) $transformations .= ",h_$height";
        if ($width || $height) $transformations .= ",c_$crop";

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
}