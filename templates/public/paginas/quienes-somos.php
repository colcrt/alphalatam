<?php
$title = 'Quiénes Somos';
ob_start();
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
    <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white mb-6">Quiénes Somos</h1>

    <div class="prose prose-slate dark:prose-invert max-w-none">
        <p class="text-lg text-slate-600 dark:text-slate-300 mb-6">
            AlphaLatam es un medio de investigación periodística independiente, enfocado principalmente en Colombia y con cobertura de hechos relevantes en América Latina.
			Nuestro trabajo se concentra especialmente en la investigación, seguimiento y análisis de casos de corrupción, abuso de poder y otros asuntos de interés público. 
			También cubrimos hechos noticiosos relevantes, buscando aportar contexto, verificar información y explicar lo que ocurre más allá de la noticia inmediata.
        </p>

        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-8 mb-4">Nuestra Misión</h2>
        <p class="text-slate-600 dark:text-slate-300 mb-4">
            AlphaLatam existe para ayudar a las personas a comprender lo que realmente está ocurriendo.
			Investigamos, verificamos, contextualizamos y conectamos información para revelar los hechos, relaciones e intereses que pueden quedar ocultos detrás de las noticias.
			Nuestro principal foco es la corrupción, el abuso de poder y el uso de los recursos públicos en Colombia, sin dejar de cubrir otros hechos relevantes para la sociedad.
			Trabajamos con independencia editorial, evidencia y rigor para ofrecer información que no solo informe, sino que permita a nuestros lectores entender, cuestionar y tomar decisiones con mayor conocimiento.
        </p>

        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-8 mb-4">Nuestra Visión</h2>
        <p class="text-slate-600 dark:text-slate-300 mb-4">
            Ser un medio de referencia en Colombia, reconocido por la calidad de sus investigaciones, la transparencia de su trabajo y la confianza de sus lectores, demostrando que un medio independiente puede ser relevante y generar impacto sin renunciar al rigor, la evidencia y la responsabilidad con la sociedad.
        </p>

        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-8 mb-4">Nuestros Valores</h2>
        <ul class="list-disc list-inside text-slate-600 dark:text-slate-300 space-y-2">
            <li><strong>Independencia:</strong> Nuestro trabajo editorial es independiente de cualquier grupo político o económico.</li>
            <li><strong>Veracidad:</strong> Cada dato publicado es verificado y documentado con fuentes confiables.</li>
            <li><strong>Transparencia:</strong> Operamos con total apertura sobre nuestros métodos y fuentes.</li>
            <li><strong>Compromiso social:</strong> Nuestro trabajo está al servicio de la ciudadanía.</li>
        </ul>
    </div>
</div>
<?php
$content = ob_get_clean();
\App\Core\View::renderLayout('public', $content, ['pageTitle' => $title]);
?>
