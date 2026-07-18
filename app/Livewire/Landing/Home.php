<?php

namespace App\Livewire\Landing;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.landing')]
#[Title('INVERSIONES LEON HIDRA E.I.R.L. | Materiales de construccion en Peru')]
class Home extends Component
{
    public array $clients = [
        'Constructoras',
        'Ferreterias',
        'Municipalidades',
        'Contratistas',
        'Maestros de obra',
        'Industria',
    ];

    public array $values = [
        ['title' => 'Calidad', 'copy' => 'Materiales seleccionados para obras que exigen rendimiento constante.', 'icon' => 'shield-check'],
        ['title' => 'Responsabilidad', 'copy' => 'Cumplimos compromisos comerciales con trazabilidad y orden operativo.', 'icon' => 'clipboard-document-check'],
        ['title' => 'Compromiso', 'copy' => 'Acompañamos cada requerimiento desde la consulta hasta el despacho.', 'icon' => 'hand-raised'],
        ['title' => 'Confianza', 'copy' => 'Atencion transparente para compras B2B, B2C e institucionales.', 'icon' => 'building-office'],
        ['title' => 'Seguridad', 'copy' => 'Priorizamos productos adecuados para entornos de trabajo exigentes.', 'icon' => 'lock-closed'],
        ['title' => 'Innovacion', 'copy' => 'Procesos preparados para escalar hacia una operacion digital.', 'icon' => 'sparkles'],
        ['title' => 'Excelencia', 'copy' => 'Mejora continua en atencion, cotizacion y abastecimiento.', 'icon' => 'star'],
    ];

    public array $categories = [
        ['name' => 'Cemento', 'icon' => 'cube', 'image' => 'https://images.unsplash.com/photo-1581094288338-2314dddb7ece?auto=format&fit=crop&w=900&q=80'],
        ['name' => 'Fierro', 'icon' => 'bars-3-bottom-left', 'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?auto=format&fit=crop&w=900&q=80'],
        ['name' => 'Tuberias', 'icon' => 'circle-stack', 'image' => 'https://images.unsplash.com/photo-1581092919535-7146ff1a590b?auto=format&fit=crop&w=900&q=80'],
        ['name' => 'Geosinteticos', 'icon' => 'squares-2x2', 'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80'],
        ['name' => 'Agregados', 'icon' => 'archive-box', 'image' => 'https://images.unsplash.com/photo-1618276722232-35db50b7d86d?auto=format&fit=crop&w=900&q=80'],
        ['name' => 'Herramientas', 'icon' => 'wrench-screwdriver', 'image' => 'https://images.unsplash.com/photo-1530124566582-a618bc2615dc?auto=format&fit=crop&w=900&q=80'],
        ['name' => 'EPP', 'icon' => 'shield-exclamation', 'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=900&q=80'],
        ['name' => 'Acabados', 'icon' => 'swatch', 'image' => 'https://images.unsplash.com/photo-1618220179428-22790b461013?auto=format&fit=crop&w=900&q=80'],
    ];

    public array $products = [
        ['name' => 'Cemento Portland', 'copy' => 'Presentaciones para obras civiles, ampliaciones y mantenimiento.', 'image' => 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=800&q=80'],
        ['name' => 'Barras de construccion', 'copy' => 'Fierro corrugado para estructuras de vivienda, comercio e industria.', 'image' => 'https://images.unsplash.com/photo-1565008447742-97f6f38c985c?auto=format&fit=crop&w=800&q=80'],
        ['name' => 'Tuberias y conexiones', 'copy' => 'Lineas sanitarias, electricas e hidraulicas para instalaciones confiables.', 'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=800&q=80'],
        ['name' => 'Equipos de proteccion', 'copy' => 'EPP para cuadrillas, almacenes y proyectos de campo.', 'image' => 'https://images.unsplash.com/photo-1581092162384-8987c1d64718?auto=format&fit=crop&w=800&q=80'],
    ];

    public array $services = [
        ['title' => 'Entrega rapida', 'copy' => 'Coordinacion de despacho para obras y puntos de venta.', 'icon' => 'truck'],
        ['title' => 'Asesoria tecnica', 'copy' => 'Orientacion para elegir materiales segun necesidad de obra.', 'icon' => 'academic-cap'],
        ['title' => 'Cotizaciones', 'copy' => 'Respuestas ordenadas para compras recurrentes o por proyecto.', 'icon' => 'document-text'],
        ['title' => 'Ventas institucionales', 'copy' => 'Atencion para empresas, entidades y contratistas.', 'icon' => 'briefcase'],
        ['title' => 'Despacho', 'copy' => 'Planificacion de entregas con foco en continuidad operativa.', 'icon' => 'map-pin'],
        ['title' => 'Atencion personalizada', 'copy' => 'Seguimiento comercial cercano antes y despues de la compra.', 'icon' => 'chat-bubble-left-right'],
    ];

    public array $stats = [
        ['label' => 'Clientes atendidos', 'value' => 480, 'suffix' => '+'],
        ['label' => 'Proyectos abastecidos', 'value' => 120, 'suffix' => '+'],
        ['label' => 'Lineas de producto', 'value' => 800, 'suffix' => '+'],
        ['label' => 'Años de experiencia', 'value' => 10, 'suffix' => '+'],
    ];

    public array $projects = [
        ['title' => 'Abastecimiento residencial', 'location' => 'Lima Metropolitana', 'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=900&q=80'],
        ['title' => 'Suministro comercial', 'location' => 'Zona centro', 'image' => 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=900&q=80'],
        ['title' => 'Obras de saneamiento', 'location' => 'Provincias', 'image' => 'https://images.unsplash.com/photo-1581093458791-9f3c3900df7b?auto=format&fit=crop&w=900&q=80'],
    ];

    public array $testimonials = [
        ['name' => 'Jefe de compras', 'company' => 'Constructora local', 'comment' => 'La respuesta comercial fue clara y el despacho se coordino sin fricciones.', 'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80'],
        ['name' => 'Administrador', 'company' => 'Ferreteria aliada', 'comment' => 'Encontramos variedad y apoyo para pedidos recurrentes.', 'photo' => 'https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&w=300&q=80'],
        ['name' => 'Contratista', 'company' => 'Proyecto privado', 'comment' => 'Nos ayudaron a ordenar la compra por etapas y priorizar entregas.', 'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80'],
    ];

    public array $faqs = [
        ['question' => '¿Atienden compras para empresas y obras?', 'answer' => 'Si. La atencion esta preparada para constructoras, comercios, instituciones, contratistas y clientes finales.'],
        ['question' => '¿Puedo solicitar una cotizacion por lista de materiales?', 'answer' => 'Si. Puedes enviar el detalle de productos, cantidades y punto de entrega para recibir una propuesta ordenada.'],
        ['question' => '¿Realizan despacho?', 'answer' => 'La disponibilidad de despacho se coordina segun volumen, ubicacion y programacion del pedido.'],
        ['question' => '¿La web puede conectarse a catalogo dinamico?', 'answer' => 'Si. Esta landing esta preparada para evolucionar a catalogo, formularios y procesos dinamicos con Livewire.'],
    ];

    public function render()
    {
        return view('livewire.landing.home');
    }
}
