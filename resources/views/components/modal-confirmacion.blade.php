{{--
    Modal de confirmación reutilizable. Lo abre resources/js/confirmacion.js cuando se envía un
    formulario con data-confirmar="¿Pregunta? Detalle…" (opcional: data-confirmar-boton, data-confirmar-tono).
    Sin JavaScript el atributo se ignora y el formulario se envía igual que antes.
--}}
<dialog id="confirmar" class="confirmar" aria-labelledby="confirmar-titulo" aria-describedby="confirmar-detalle">
    <div class="p-6 text-center sm:p-7">
        <span data-confirmar-icono="peligro" hidden class="mx-auto grid size-14 place-items-center rounded-full bg-red-50 text-red-700 ring-8 ring-red-50/60"><x-heroicon-o-exclamation-triangle class="size-8" aria-hidden="true" /></span>
        <span data-confirmar-icono="normal" class="mx-auto grid size-14 place-items-center rounded-full bg-bosque-100 text-bosque-700 ring-8 ring-bosque-50"><x-heroicon-o-question-mark-circle class="size-8" aria-hidden="true" /></span>
        <h2 id="confirmar-titulo" data-confirmar-titulo class="mt-4 text-xl font-semibold leading-snug"></h2>
        <p id="confirmar-detalle" data-confirmar-detalle class="mt-2 text-sm leading-relaxed text-stone-700"></p>
    </div>
    <div class="flex flex-col-reverse gap-2 border-t border-bosque-100 bg-bosque-50 px-6 py-4 sm:flex-row sm:justify-end">
        <button type="button" data-confirmar-no class="boton-secundario justify-center">Cancelar</button>
        <button type="button" data-confirmar-si class="boton-primario justify-center">Confirmar</button>
    </div>
</dialog>
