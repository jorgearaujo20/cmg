<style>
    #modalVisualizarMidia .modal-content { background: #0b0f19; border: none; border-radius: 18px; overflow: hidden; }
    .vis-midia-palco { position: relative; background: #0b0f19; display: flex; align-items: center; justify-content: center; min-height: 300px; max-height: 70vh; }
    .vis-midia-palco img, .vis-midia-palco video { max-width: 100%; max-height: 70vh; object-fit: contain; display: block; }
    .vis-midia-fechar {
        position: absolute; top: 12px; right: 12px; z-index: 5; width: 38px; height: 38px; border-radius: 50%;
        border: none; background: rgba(255,255,255,.15); color: #fff; font-size: 16px; backdrop-filter: blur(6px);
    }
    .vis-midia-fechar:hover { background: rgba(255,255,255,.3); }
    .vis-midia-info { background: #fff; padding: 18px 22px; }
    .vis-midia-info h5 { font-weight: 800; color: #0f172a; font-size: 17px; margin: 0 0 4px; }
    .vis-midia-info p { color: #64748b; font-size: 13px; margin: 0 0 12px; white-space: pre-line; }
    .vis-midia-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .vis-midia-chips span { font-size: 11.5px; font-weight: 600; color: #475569; background: #f1f5f9; border-radius: 50px; padding: 5px 12px; }
    .vis-midia-chips i { color: #94a3b8; margin-right: 4px; }
</style>

<div class="modal fade" id="modalVisualizarMidia" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="vis-midia-palco" id="vis-midia-palco">
                <button type="button" class="vis-midia-fechar" data-dismiss="modal" aria-label="Fechar"><i class="fas fa-times"></i></button>
                <div class="loading" id="vis-midia-loading"></div>
            </div>
            <div class="vis-midia-info">
                <h5 id="vis-midia-titulo"></h5>
                <p id="vis-midia-legenda"></p>
                <div class="vis-midia-chips">
                    <span><i class="fas fa-signal"></i><b id="vis-midia-situacao"></b></span>
                    <span><i class="far fa-calendar-alt"></i><b id="vis-midia-periodo"></b></span>
                    <span><i class="fas fa-sort-numeric-down"></i>Ordem <b id="vis-midia-ordem"></b></span>
                    <span><i class="far fa-hdd"></i><b id="vis-midia-tamanho"></b></span>
                </div>
            </div>
        </div>
    </div>
</div>
