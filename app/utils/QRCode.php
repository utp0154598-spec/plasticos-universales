<?php
// Función simplificada para generar QR en texto (compatible sin librerías externas)
// Para QR visual real, usa: https://github.com/Kazhnuz/PHPQRCode

class SimpleQRCode {
    public static function generateDataURI($text, $size = 150) {
        // Usar API gratuita de qrserver para generar QR
        $encoded = urlencode($text);
        return "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data={$encoded}";
    }
    
    public static function generateHTML($text, $size = 150, $alt = 'QR Code') {
        $uri = self::generateDataURI($text, $size);
        return "<img src='{$uri}' alt='{$alt}' style='border: 2px solid #2c5f8d; padding: 10px; background: white; border-radius: 8px;'>";
    }

    /**
     * Validar integridad del QR - verifica que se genera correctamente
     * usando la API de qrserver
     */
    public static function validarIntegridad($texto, $size = 150) {
        if (empty($texto)) {
            return ['valido' => false, 'error' => 'Texto vacío para QR'];
        }

        $url = self::generateDataURI($texto, $size);
        
        try {
            // Verificar que la URL sea accesible
            $headers = @get_headers($url, 1);
            
            if ($headers === false || !isset($headers[0])) {
                return ['valido' => false, 'error' => 'No se pudo acceder a la API de QR'];
            }

            // Verificar que sea una respuesta 200 OK
            if (strpos($headers[0], '200') === false) {
                return ['valido' => false, 'error' => 'API de QR retornó error: ' . $headers[0]];
            }

            // Verificar Content-Type
            $contentType = $headers['content-type'] ?? '';
            if (strpos($contentType, 'image') === false) {
                return ['valido' => false, 'error' => 'Respuesta no es imagen PNG'];
            }

            return [
                'valido' => true,
                'url' => $url,
                'tamaño' => strlen($texto),
                'mensaje' => 'QR validado correctamente'
            ];
        } catch (Exception $e) {
            return ['valido' => false, 'error' => 'Excepción al validar: ' . $e->getMessage()];
        }
    }

    /**
     * Verificar integridad de múltiples códigos
     */
    public static function validarMultiples($textos = []) {
        $resultados = [];
        foreach ($textos as $texto) {
            $resultados[$texto] = self::validarIntegridad($texto);
        }
        return $resultados;
    }
}
?>
