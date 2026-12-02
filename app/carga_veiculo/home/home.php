<?php
/**
 * View: Painel Operacional Next-Gen — Triagem de Carga de Veículos
 * Subsistema: Módulo de Logística (Sistema CMG)
 * Diretrizes: Premium Minimalist, Fluid Grid, Random Compliance Flow.
 */

// Inicia a sessão caso ainda não tenha sido iniciada no seu sistema (Fundamentos de Software)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tempo de exibição de cada imagem no popup de mídias (vídeos usam a própria duração)
define('TEMPO_EXIBICAO_INSTRUCAO_MS', 7000);

// Controle de login: as mídias são exibidas apenas uma vez por sessão
$instrucaoJaExibidaNoLoginAtual = isset($_SESSION['cmg_instrucao_vista_no_login']) && $_SESSION['cmg_instrucao_vista_no_login'] === true;

// MÍDIAS DO APLICATIVO (cadastradas no DIRTRANS > MÍDIAS APLICATIVO)
// Se a tabela estiver vazia, nenhum popup é exibido e a home abre direto.
$midiasAplicativo = [];
if (!$instrucaoJaExibidaNoLoginAtual) {
    include_once __DIR__ . '/../../../config/connect.php';
    include_once __DIR__ . '/../../dirtrans/midia_app/models/midia_repository.php';
    $midiasAplicativo = midia_app_listar_exibicao($conn);

    if (!empty($midiasAplicativo)) {
        $_SESSION['cmg_instrucao_vista_no_login'] = true;
    }
}
?>
<style>
    /* Design System & Tokens - Linha CMG Premium Pro */
    .Card-Carga-Container-Pro {
        background: #ffffff;
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .Modern-Search-Box {
        display: flex;
        align-items: center;
        background-color: #f1f5f9;
        border: 2px solid transparent;
        border-radius: 16px;
        padding: 4px 18px;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        width: 100%;
    }
    
    .Modern-Search-Box:focus-within {
        background-color: #ffffff;
        border-color: #6366f1;
        box-shadow: 0 12px 30px rgba(99, 102, 241, 0.08);
    }

    .Modern-Search-Box .icon-search-ui {
        font-size: 15px;
        color: #94a3b8;
        margin-right: 12px;
        transition: color 0.25s ease;
    }

    .Modern-Search-Box:focus-within .icon-search-ui {
        color: #6366f1;
    }

    .Modern-Search-Box .input-core-saas {
        border: none;
        background: transparent;
        height: 48px;
        font-size: 14.5px;
        font-weight: 600;
        color: #0f172a;
        width: 100%;
        letter-spacing: -0.2px;
    }

    .Modern-Search-Box .input-core-saas:focus {
        outline: none;
        box-shadow: none;
    }

    /* Emblema Informativo de Alerta */
    .Pro-Alert-Banner {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);
        border: 1px solid rgba(239, 68, 68, 0.15);
        color: #dc2626;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: -0.1px;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.03);
    }
    
    .Pro-Alert-Banner i {
        font-size: 15px;
    }

    /* Otimização responsiva fluida */
    @media (max-width: 991px) {
        .header-action-grid {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 16px;
        }
        .search-field-wrapper {
            max-width: 100% !important;
        }
        .Pro-Alert-Banner {
            width: 100%;
            justify-content: center;
            padding: 14px;
        }
    }
</style>

<?php if (!empty($midiasAplicativo)): ?>
<style>
    .midia-popup {
        position: fixed; inset: 0; z-index: 10000; background: rgba(2, 6, 23, .94);
        display: flex; align-items: center; justify-content: center; opacity: 0;
        transition: opacity .35s cubic-bezier(.4, 0, .2, 1);
    }
    .midia-popup.visivel { opacity: 1; }
    .midia-popup-caixa {
        position: relative; width: 95%; max-width: 500px; height: 85vh; border-radius: 18px; overflow: hidden;
        background: #0b0f19; box-shadow: 0 25px 60px -12px rgba(0, 0, 0, .6);
    }
    .midia-popup-progresso { position: absolute; top: 12px; left: 12px; right: 12px; display: flex; gap: 4px; z-index: 4; }
    .midia-popup-progresso span { flex: 1; height: 3px; border-radius: 3px; background: rgba(255, 255, 255, .3); overflow: hidden; }
    .midia-popup-progresso span i { display: block; height: 100%; width: 0; background: #fff; }
    .midia-popup-som {
        position: absolute; top: 24px; right: 12px; z-index: 5; width: 38px; height: 38px; border-radius: 50%; border: none;
        background: rgba(255, 255, 255, .16); color: #fff; font-size: 14px; backdrop-filter: blur(6px); cursor: pointer; display: none;
    }
    .midia-popup-slide { position: absolute; inset: 0; display: none; align-items: center; justify-content: center; }
    .midia-popup-slide.ativo { display: flex; animation: midiaFade .35s ease; }
    .midia-popup-slide img, .midia-popup-slide video { width: 100%; height: 100%; object-fit: contain; }
    .midia-popup-texto {
        position: absolute; left: 0; right: 0; bottom: 0; z-index: 3; padding: 60px 20px 22px; color: #fff;
        background: linear-gradient(to top, rgba(2, 6, 23, .92), rgba(2, 6, 23, 0));
    }
    .midia-popup-texto h5 { font-size: 17px; font-weight: 800; margin: 0 0 4px; color: #fff; }
    .midia-popup-texto p { font-size: 13px; margin: 0; color: rgba(255, 255, 255, .85); white-space: pre-line; }
    @keyframes midiaFade { from { opacity: 0; transform: scale(.985); } to { opacity: 1; transform: scale(1); } }
</style>

<div id="midia-app-popup" class="midia-popup" role="dialog" aria-modal="true" aria-label="Comunicado">
    <div class="midia-popup-caixa">
        <div class="midia-popup-progresso">
            <?php foreach ($midiasAplicativo as $m): ?><span><i></i></span><?php endforeach; ?>
        </div>
        <button type="button" class="midia-popup-som" id="midia-popup-som" aria-label="Ativar som"><i class="fas fa-volume-mute"></i></button>

        <?php foreach ($midiasAplicativo as $m):
            $src = htmlspecialchars(midia_app_caminho_web($m['arquivo']), ENT_QUOTES, 'UTF-8'); ?>
        <div class="midia-popup-slide" data-tipo="<?= $m['tipo'] === 'video' ? 'video' : 'imagem' ?>">
            <?php if ($m['tipo'] === 'video'): ?>
                <video src="<?= $src ?>" muted playsinline preload="auto"></video>
            <?php else: ?>
                <img src="<?= $src ?>" alt="<?= htmlspecialchars($m['titulo'], ENT_QUOTES, 'UTF-8') ?>" loading="eager">
            <?php endif; ?>
            <div class="midia-popup-texto">
                <h5><?= htmlspecialchars($m['titulo'], ENT_QUOTES, 'UTF-8') ?></h5>
                <?php if (!empty($m['legenda'])): ?><p><?= htmlspecialchars($m['legenda'], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
(function midiaAppPopup() {
    const TEMPO_IMAGEM_MS = <?= TEMPO_EXIBICAO_INSTRUCAO_MS ?>;
    const popup   = document.getElementById('midia-app-popup');
    const slides  = popup.querySelectorAll('.midia-popup-slide');
    const barras  = popup.querySelectorAll('.midia-popup-progresso i');
    const btnSom  = document.getElementById('midia-popup-som');
    let atual = -1, timer = null, inicio = 0, frame = null, comSom = false;

    function pararMidiaAtual() {
        clearTimeout(timer);
        cancelAnimationFrame(frame);
        const v = slides[atual] && slides[atual].querySelector('video');
        if (v) { v.pause(); v.onended = null; v.onerror = null; }
    }

    function animarBarra(duracaoMs, video) {
        cancelAnimationFrame(frame);
        const barra = barras[atual];
        const passo = () => {
            const pct = video
                ? (video.duration ? (video.currentTime / video.duration) * 100 : 0)
                : Math.min(100, ((Date.now() - inicio) / duracaoMs) * 100);
            barra.style.width = pct + '%';
            if (pct < 100) frame = requestAnimationFrame(passo);
        };
        passo();
    }

    function mostrar(indice) {
        if (indice < 0) indice = 0;
        if (indice >= slides.length) { fechar(); return; }
        pararMidiaAtual();
        atual = indice;

        slides.forEach((s, i) => s.classList.toggle('ativo', i === atual));
        barras.forEach((b, i) => { b.style.width = i < atual ? '100%' : '0%'; });

        const video = slides[atual].querySelector('video');
        btnSom.style.display = video ? 'block' : 'none';
        inicio = Date.now();

        if (video) {
            video.currentTime = 0;
            video.muted = !comSom;
            video.onended = () => mostrar(atual + 1);
            // Se o vídeo não carregar, avança para não travar o usuário no popup
            video.onerror = () => mostrar(atual + 1);
            video.play().catch(() => { video.muted = true; video.play().catch(() => {}); });
            animarBarra(0, video);
        } else {
            animarBarra(TEMPO_IMAGEM_MS, null);
            timer = setTimeout(() => mostrar(atual + 1), TEMPO_IMAGEM_MS);
        }
    }

    function fechar() {
        pararMidiaAtual();
        popup.classList.remove('visivel');
        setTimeout(() => popup.remove(), 350);
    }

    btnSom.addEventListener('click', () => {
        comSom = !comSom;
        const v = slides[atual].querySelector('video');
        if (v) v.muted = !comSom;
        btnSom.innerHTML = comSom ? '<i class="fas fa-volume-up"></i>' : '<i class="fas fa-volume-mute"></i>';
    });

    requestAnimationFrame(() => popup.classList.add('visivel'));
    mostrar(0);
})();
</script>
<?php endif; ?>

<section class="section animate__animated animate__fadeIn">
    <div class="section-body">
        
        <div id="alert_hab"></div>
        <div id="alert_per"></div>
        
        <div class="row">
            <div class="col-12">
                <div class="card Card-Carga-Container-Pro">
                    
                    <div class="card-header bg-white pt-4 pb-3 px-4 border-bottom-0">
                        <div class="d-flex justify-content-between align-items-center w-100 header-action-grid">
                            
                            <div class="search-field-wrapper" style="flex: 1; max-width: 460px; width: 100%;">
                                <div class="Modern-Search-Box">
                                    <i class="fas fa-search icon-search-ui"></i>
                                    <input class="input-core-saas" type="text" placeholder="Buscar por placa, modelo ou motorista..." aria-label="Pesquisar veículo" id="pesquisa-veiculo" autocomplete="off">
                                </div>
                            </div>
                            
                            <div>
                                <div class="Pro-Alert-Banner animate__animated animate__headShake">
                                    <i class="fas fa-history"></i>
                                    <span>Histórico ativo: exibindo apenas veículos que já foram carregados</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-body px-4 pb-4 pt-2">
                        <ul class="list-unstyled mb-0" id="lista-veiculo">
                        </ul>
                    </div>

                </div>
            </div>
        </div>
        
    </div>
</section>

<?php
// Modais de Ciclo de Vida do Carregamento
include_once 'modals/cadastrar.php';
include_once 'modals/visualizar.php';
include_once 'modals/passarCargaVeiculo.php';
include_once 'modals/problema_veiculo.php';
include_once 'modals/fotoVeiculo.php';
?>

<script src="app/carga_veiculo/home/home.js?v=<?= time(); ?>"></script>
