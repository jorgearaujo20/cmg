const uri = 'app/sair/controller.php';

/**
 * UI Component: Emissor de Mensagens de Feedback Premium (System Design Pattern)
 * Diretrizes: Premium Minimalist, Typography-Driven UX, Smooth Transitions.
 * * @param {string} tipoIcone   - Tipo de feedback ('success', 'error', 'warning', 'info')
 * @param {string} mensagemTexto - Mensagem principal descritiva da ação realizada
 * @param {number} tempoDuracaoMs - Tempo que a mensagem fica na tela (Padrão: 1800ms para legibilidade)
 */
function exibirMensagemFeedbackNotificacao(tipoIcone, mensagemTexto, tempoDuracaoMs = 1800) {
    // Definição cromática refinada e minimalista baseada no tipo de evento
    let corDestaqueStatus = '#3b82f6'; // Azul Info Padrão
    
    if (tipoIcone === 'success') corDestaqueStatus = '#10b981'; // Verde Esmeralda Moderno
    if (tipoIcone === 'error') corDestaqueStatus = '#ef4444';   // Vermelho Escarlate CMG
    if (tipoIcone === 'warning') corDestaqueStatus = '#f59e0b'; // Ambar Alerta

    Swal.fire({
        icon: tipoIcone,
        html: `
            <div style="font-family: 'Inter', system-ui, -apple-system, sans-serif; padding: 6px 12px 0 12px; text-align: center;">
                <p style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0; letter-spacing: -0.3px; line-height: 1.4;">
                    ${mensagemTexto}
                </p>
            </div>
        `,
        iconColor: corDestaqueStatus,
        showConfirmButton: false,
        timer: tempoDuracaoMs,
        timerProgressBar: true, // Barra de progresso sutil na base (excelente para feedback mecânico ao usuário)
        allowOutsideClick: false,
        background: '#ffffff',
        position: 'center', // Pode alterar para 'top-end' se preferir estilo Toast no canto superior direito
        showClass: {
            popup: 'animate__animated animate__fadeInUp animate__faster' // Entrada suave para cima
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutDown animate__faster' // Saída elegante para baixo
        },
        customClass: {
            popup: 'border-0 rounded-4 shadow-lg pb-4 px-3', // Cantos arredondados premium idênticos ao painel principal
            timerProgressBar: 'bg-gradient-to-r' // Permite estilização da barra
        },
        didOpen: () => {
            // Aplica via código a cor exata do status na barra de progresso do SweetAlert
            const barraProgresso = Swal.getTimerProgressBar();
            if (barraProgresso) {
                barraProgresso.style.backgroundColor = corDestaqueStatus;
                barraProgresso.style.height = '3px';
            }
        }
    });
}

$('.btn-sair').click(function() {
    Swal.fire({
        title: '<div style="font-size: 18px; font-weight: 800; color: #0f172a;"><i class="fas fa-sign-out-alt text-danger animate__animated animate__pulse animate__infinite" style="margin-right: 8px;"></i> Encerrar Sessão?</div>',
        html: `
            <div style="text-align: center; padding: 10px 0;">
                <p style="font-size: 14px; font-weight: 600; color: #334155; margin: 0; line-height: 1.5;">
                    Tem certeza que deseja <strong style="color: #ef4444;">SAIR</strong> do sistema?
                </p>
                <small style="color: #64748b; display: block; margin-top: 8px; font-weight: 600; line-height: 1.4;">
                    Suas alterações pendentes de turno ou cargas serão preservadas na base de dados da CMG.
                </small>
            </div>
        `,
        icon: "warning",
        width: "420px",
        showCancelButton: true,
        confirmButtonColor: "#ef4444", 
        cancelButtonColor: "#64748b",  
        confirmButtonText: '<i class="fas fa-door-open mr-1"></i> SIM, SAIR',
        cancelButtonText: '<i class="fas fa-times mr-1"></i> CANCELAR',
        reverseButtons: true, 
        allowOutsideClick: false,
        customClass: {
            popup: 'rounded-4 shadow-lg p-3',
            htmlContainer: 'm-0 p-0',
            confirmButton: 'font-weight-bold px-4 mx-1',
            cancelButton: 'font-weight-bold px-4 mx-1'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            console.log("[DEBUG CMG] Solicitação de Logout confirmada. Destruindo sessão ativa...");
            
            // FIX DE SYSTEM DESIGN: Limpa o armazenamento local de sessão do navegador imediatamente na saída
            sessionStorage.clear();

            if (typeof loading === 'function') loading();

            axios.get(uri + '?sair')
                .then(resp => {
                    console.log("[DEBUG CMG] Resposta da destruição de sessão recebida:", resp.data);
                    
                    if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                    
                    exibirMensagemFeedbackNotificacao('success', 'Logout efetuado com sucesso!');
                    
                    setTimeout(() => {
                        window.location = resp.data;
                    }, 1800);
                })
                .catch(error => {
                    if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                    console.error("[DEBUG CMG] Erro crítico ao processar encerramento de sessão:", error);
                    exibirMensagemFeedbackNotificacao('error', 'Falha ao processar a desconexão.');
                });
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            console.log("[DEBUG CMG] Logout abortado pelo operador. Permanecendo no painel.");
        }
    });
});