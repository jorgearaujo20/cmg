<style>
    .profile-container {
        font-family: system-ui, -apple-system, sans-serif;
        background: transparent;
    }

    .profile-card {
        border: none !important;
        border-radius: 20px !important;
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08) !important;
        background: #ffffff !important;
        overflow: hidden;
        border: 1px solid #e2e8f0 !important;
    }

    /* Topo do Perfil Estilizado */
    .profile-cover-header {
        background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);
        padding: 32px 24px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .profile-avatar-circle {
        width: 64px;
        height: 64px;
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 24px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .profile-meta-title {
        margin: 0;
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .profile-meta-subtitle {
        margin: 4px 0 0 0;
        color: #c7d2fe;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Corpo Dividido em Secções */
    .profile-body-content {
        padding: 24px !important;
        display: flex;
        flex-direction: column;
        gap: 28px;
    }

    .profile-section-title {
        font-size: 11px;
        font-weight: 800;
        color: #4f46e5;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid #eef2f6;
        padding-bottom: 6px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Grid de Dados */
    .profile-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px 24px;
    }

    @media (max-width: 576px) {
        .profile-info-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }
    }

    /* Itens de Informação Sóbrios */
    .info-group {
        background: #f8fafc;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid #f1f5f9;
        transition: all 0.2s;
    }

    .info-group:hover {
        background: #f1f5f9;
        border-color: #e2e8f0;
    }

    .info-label {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        display: block;
        margin-bottom: 2px;
    }

    .info-value {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        display: block;
        word-break: break-word;
    }

    /* Botão de Ação Lateral */
    .btn-profile-edit {
        background: #ffffff !important;
        color: #475569 !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        padding: 9px 18px !important;
        border-radius: 10px !important;
        transition: all 0.2s ease-in-out !important;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .btn-profile-edit:hover {
        background: #f8fafc !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
        transform: translateY(-1px);
    }
</style>

<section class="section animate__animated animate__backInDown profile-container">

    <form id="form-edit-profile">
        <input type="hidden" class="id_efetivo" name="id_efetivo">

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card profile-card">

                        <div class="profile-cover-header">
                            <div class="profile-avatar-circle">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div>
                                <h4 class="profile-meta-title">Ficha Cadastral</h4>
                                <p class="profile-meta-subtitle">Controle Operacional de Efetivos</p>
                            </div>
                        </div>

                        <div class="profile-body-content">

                            <div>
                                <div class="profile-section-title">
                                    <i class="fas fa-id-card-alt"></i> Dados Identificatórios
                                </div>
                                <div class="profile-info-grid">
                                    <div class="info-group">
                                        <span class="info-label">Matrícula</span>
                                        <span class="info-value" id="matricula">-</span>
                                    </div>
                                    <div class="info-group">
                                        <span class="info-label">Completo</span>
                                        <span class="info-value" id="nome">-</span>
                                    </div>
                                    <div class="info-group">
                                        <span class="info-label">Graduação / Posto</span>
                                        <span class="info-value" id="graduacao">-</span>
                                    </div>
                                    <div class="info-group">
                                        <span class="info-label">Instituição</span>
                                        <span class="info-value" id="instituicao">-</span>
                                    </div>
                                    <div class="info-group">
                                        <span class="info-label">CPF</span>
                                        <span class="info-value" id="cpf">-</span>
                                    </div>
                                    <div class="info-group">
                                        <span class="info-label">Telefone de Contato</span>
                                        <span class="info-value" id="telefone">-</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="profile-section-title" style="color: #0284c7;">
                                    <i class="fas fa-id-card"></i> Habilitação e Controle de Frota
                                </div>
                                <div class="profile-info-grid">
                                    <div class="info-group" style="border-left: 3px solid #0284c7;">
                                        <span class="info-label">Nº do Registro CNH</span>
                                        <span class="info-value" id="cnh">-</span>
                                    </div>
                                    <div class="info-group" style="border-left: 3px solid #0284c7;">
                                        <span class="info-label">Categoria</span>
                                        <span class="info-value" id="categoria">-</span>
                                    </div>
                                    <div class="info-group" style="border-left: 3px solid #0284c7;">
                                        <span class="info-label">Data de Validade</span>
                                        <span class="info-value" id="validade">-</span>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div style="padding: 20px 24px 28px 24px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; width: 100%; box-sizing: border-box; margin-bottom: 0;">
                            <a href="#" class="btn-profile-edit btn-edit-profile" style="margin: 0 !important; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-pen" style="font-size: 11px; color: #d5e03b;"></i> Atualizar Cadastro
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>

</section>

<?php
include_once 'modals/edit_profile.php';
?>

<script src="app/carga_veiculo/profile/profile.js?t=<?= time() ?>"></script>