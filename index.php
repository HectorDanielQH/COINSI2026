<!doctype html>
    <html lang="es">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width,initial-scale=1">
            <title>RAG | UNA Puno</title>
            <link rel="stylesheet" href="estilos.css">
        </head>
        <body>
            <main>
                <small>DEMOSTRACIÓN ACADÉMICA · PHP + MYSQL + GROK</small>
                <h1>Asistente de normativa universitaria</h1>
                <p>Resolución Rectoral 0443-2026-R-UNA · 
                    <a href="reglamento.pdf" target="_blank">PDF original</a>
                </p>
                <form id="form">
                    <label for="pregunta">Pregunta</label>
                    <textarea id="pregunta" name="pregunta" required maxlength="1000">¿Cuál es el horario de atención?</textarea>
                    <label>Generación 
                        <select name="modo">
                            <option value="manual">Manual (Grok / ChatGPT)</option>
                            <option value="api" selected>Grok API</option>
                        </select>
                    </label>
                    <button id="enviar">Consultar</button>
                </form>
                <h2>R · Evidencia recuperada</h2>
                <div id="fuentes"></div>
                <h2>A · Prompt aumentado</h2>
                <textarea id="prompt" readonly rows="7"></textarea>
                <button id="copiar" type="button">Copiar prompt</button>
                <h2>G · Respuesta</h2>
                <pre id="respuesta">Esperando consulta.</pre>
            </main>
        <script>
            const $=id=>document.getElementById(id);
            $('form').onsubmit=async e=>{
                e.preventDefault();
                $('enviar').disabled=true;
                $('respuesta').textContent='Consultando...';
                $('fuentes').replaceChildren();
                $('prompt').value='';
                try{
                    const r=await fetch('consultar.php',{
                        method:'POST',
                        body:new FormData(e.target)
                    });
                    const d=await r.json();
                    $('respuesta').textContent=d.respuesta;
                    $('prompt').value=d.prompt||'';
                    for(const f of d.fuentes||[])
                    {
                        const el=document.createElement('article');
                        el.textContent=`Artículo ${f.articulo} · Página PDF ${f.pagina}\n${f.contenido}`;
                        $('fuentes').append(el);
                    }
                }
                catch(e){
                    $('respuesta').textContent='Error de conexión.';
                }
                finally{
                    $('enviar').disabled=false;
                }
            };
            $('copiar').onclick=async()=>{
                try{
                    await navigator.clipboard.writeText($('prompt').value);
                    $('copiar').textContent='Copiado';
                }catch(e){
                    $('prompt').select();
                }
            };
        </script>
    </body>
</html>
