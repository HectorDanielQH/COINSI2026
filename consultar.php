<?php
header('Content-Type: application/json; charset=utf-8');
try {
    require __DIR__.'/config.php'; 
    require __DIR__.'/grok.php';

    $pregunta = trim($_POST['pregunta'] ?? '');
    
    if (!$pregunta || strlen($pregunta)>2000) 
        throw new RuntimeException('Introduce una pregunta válida.');
    // R: recuperación léxica
    $sql = 'SELECT articulo,pagina,titulo,contenido,
            MATCH(titulo,contenido) 
            AGAINST(? IN NATURAL LANGUAGE MODE) AS relevancia 
            FROM documentos 
            WHERE 
            MATCH(titulo,contenido)
            AGAINST(? IN NATURAL LANGUAGE MODE)>0 
            ORDER BY relevancia DESC LIMIT 3';
    
    $stmt=$pdo->prepare($sql);
    
    $stmt->execute([$pregunta,$pregunta]); 
    
    $fuentes=$stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // A: aumentar la pregunta con evidencia
    $contexto=''; 
    foreach($fuentes as $f) 
        $contexto .= "Artículo {$f['articulo']} | Página PDF {$f['pagina']}\n{$f['contenido']}\n\n";
    $prompt="Resolución Rectoral 0443-2026-R-UNA. Responde solo con los fragmentos resumidos siguientes. Cita artículo y página PDF. Si no hay evidencia suficiente, dilo.\nEVIDENCIA:\n$contexto\nPREGUNTA:\n$pregunta";
    // G: generación remota o manual
    $respuesta='Copia el prompt y pégalo en Grok o ChatGPT.';
    
    if (!$fuentes) 
        $respuesta='No se recuperó evidencia suficiente.';

    elseif (($_POST['modo'] ?? '')==='api') 
        { 
            try {
                $respuesta=consultarGrok($prompt,$apiKey,$modelo);
            } 
            catch(Throwable $e){
                $respuesta=$e->getMessage();
            } 
        }
    echo json_encode(compact('respuesta','fuentes','prompt'),JSON_UNESCAPED_UNICODE);
} 
catch(Throwable $e) {
    http_response_code(400);
    echo json_encode(['respuesta'=>'No se pudo procesar la consulta. Revisa MySQL y la configuración.','fuentes'=>[],'prompt'=>''],JSON_UNESCAPED_UNICODE);
}
