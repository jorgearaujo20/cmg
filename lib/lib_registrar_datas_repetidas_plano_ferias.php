<?php

function analisarConflitosFerias($dadosReparticao, $dadosPeriodo) {
    $conflitos = [];
    
    // Organizar usuários por repartição
    $usuariosPorReparticao = [];
    foreach ($dadosReparticao as $usuario) {
        $reparticao = $usuario['reparticao'];
        $usuariosPorReparticao[$reparticao][] = [
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
            'sigla' => $usuario['sigla']
        ];
    }
    
    // Para cada repartição, verificar conflitos
    foreach ($usuariosPorReparticao as $reparticao => $usuarios) {
        if (count($usuarios) < 2) {
            continue; // Não há conflitos possíveis com apenas um usuário
        }
        
        $periodosReparticao = [];
        
        // Coletar todos os períodos da repartição
        foreach ($usuarios as $usuario) {
            $planoUsuario = encontrarPlanoPorUsuario($dadosPeriodo, $usuario['id']);
            if ($planoUsuario && !empty($planoUsuario['periodo'])) {
                $periodos = parsePeriodos($planoUsuario['periodo']);
                $periodosReparticao[$usuario['id']] = [
                    'periodos' => $periodos,
                    'nome' => $usuario['nome'],
                    'sigla' => $usuario['sigla']
                ];
            }
        }
        
        // Verificar conflitos entre os usuários da mesma repartição
        $conflitosReparticao = encontrarConflitosReparticao($periodosReparticao, $reparticao);
        if (!empty($conflitosReparticao)) {
            $conflitos = array_merge($conflitos, $conflitosReparticao);
        }
    }
    
    return $conflitos;
}

function encontrarPlanoPorUsuario($dadosPeriodo, $usuarioId) {
    foreach ($dadosPeriodo as $plano) {
        if ($plano['id'] == $usuarioId) {
            return $plano;
        }
    }
    return null;
}

function parsePeriodos($stringPeriodos) {
    $periodos = [];
    
    // Remover colchetes externos e dividir os períodos
    $stringPeriodos = trim($stringPeriodos, '[]');
    $arrayPeriodos = explode('],[', $stringPeriodos);
    
    foreach ($arrayPeriodos as $periodoStr) {
        $periodoStr = trim($periodoStr, '[]');
        
        // Para o formato "[2025-10-06],[2025-11-24],[2025-12-08]" 
        // onde cada data é um ponto único, não um intervalo
        $datas = explode(',', $periodoStr);
        
        foreach ($datas as $dataStr) {
            $dataStr = trim($dataStr, '[] ');
            if (!empty($dataStr)) {
                $data = DateTime::createFromFormat('Y-m-d', $dataStr);
                if ($data) {
                    // Para datas únicas, consideramos o mesmo dia para início e fim
                    $periodos[] = [
                        'inicio' => clone $data,
                        'fim' => clone $data
                    ];
                }
            }
        }
    }
    
    return $periodos;
}

function encontrarConflitosReparticao($periodosReparticao, $reparticao) {
    $conflitos = [];
    $usuariosIds = array_keys($periodosReparticao);
    
    // Comparar cada usuário com todos os outros
    for ($i = 0; $i < count($usuariosIds); $i++) {
        for ($j = $i + 1; $j < count($usuariosIds); $j++) {
            $usuario1Id = $usuariosIds[$i];
            $usuario2Id = $usuariosIds[$j];
            
            $usuario1 = $periodosReparticao[$usuario1Id];
            $usuario2 = $periodosReparticao[$usuario2Id];
            
            $conflitosPares = encontrarConflitosEntreUsuarios(
                $usuario1['periodos'],
                $usuario2['periodos'],
                $usuario1Id,
                $usuario1['nome'],
                $usuario1['sigla'],
                $usuario2Id,
                $usuario2['nome'],
                $usuario2['sigla'],
                $reparticao
            );
            
            if (!empty($conflitosPares)) {
                $conflitos = array_merge($conflitos, $conflitosPares);
            }
        }
    }
    
    return $conflitos;
}

function encontrarConflitosEntreUsuarios($periodosUsuario1, $periodosUsuario2, $idUsuario1, $nomeUsuario1, $siglaUsuario1, $idUsuario2, $nomeUsuario2, $siglaUsuario2, $reparticao) {
    $conflitos = [];
    
    foreach ($periodosUsuario1 as $periodo1) {
        foreach ($periodosUsuario2 as $periodo2) {
            if (datasSobrepoem($periodo1['inicio'], $periodo1['fim'], $periodo2['inicio'], $periodo2['fim'])) {
                // Para datas únicas, o conflito é exatamente na mesma data
                $inicioConflito = $periodo1['inicio'] > $periodo2['inicio'] ? $periodo1['inicio'] : $periodo2['inicio'];
                $fimConflito = $periodo1['fim'] < $periodo2['fim'] ? $periodo1['fim'] : $periodo2['fim'];
                
                $conflitos[] = [
                    'reparticao' => $reparticao,
                    'usuario1' => [
                        'id' => $idUsuario1,
                        'nome' => $nomeUsuario1,
                        'sigla' => $siglaUsuario1
                    ],
                    'usuario2' => [
                        'id' => $idUsuario2,
                        'nome' => $nomeUsuario2,
                        'sigla' => $siglaUsuario2
                    ],
                    'data_inicio_conflito' => $inicioConflito->format('d/m/Y'),
                    'data_fim_conflito' => $fimConflito->format('d/m/Y'),
                    'periodo_usuario1' => $periodo1['inicio']->format('d/m/Y'),
                    'periodo_usuario2' => $periodo2['inicio']->format('d/m/Y'),
                    'dias_conflito' => calcularDiasConflito($inicioConflito, $fimConflito)
                ];
            }
        }
    }
    
    return $conflitos;
}

function datasSobrepoem($inicio1, $fim1, $inicio2, $fim2) {
    return $inicio1 <= $fim2 && $inicio2 <= $fim1;
}

function calcularDiasConflito($inicio, $fim) {
    $diferenca = $inicio->diff($fim);
    return $diferenca->days + 1; // +1 para incluir o dia inicial
}

// Função para exibir os conflitos de forma destacada
function exibirConflitos($conflitos) {
    if (empty($conflitos)) {
        $html = "<p style='color: green; font-weight: bold; padding: 10px;'>✅ Nenhum conflito de férias encontrado.</p>";
        return ['success'=>false,'html'=>$html];
    }
    
    $html  = "<h5 style='color: red; background-color: #ffe6e6; padding: 10px; border: 2px solid red;'>🚨 CONFLITOS DE FÉRIAS ENCONTRADOS</h5>";
    
    foreach ($conflitos as $index => $conflito) {
        $html .= "<div style='border: 2px solid red; padding: 15px; margin: 10px 0; background-color: #fff0f0; border-radius: 5px;'>";
        $html .= "<h4 style='color: red; margin-top: 0;'>Conflito #" . ($index + 1) . "</h4>";
        $html .= "<strong>Repartição:</strong> " . htmlspecialchars($conflito['reparticao']) . "<br>";
        $html .= "<strong>Usuários em conflito:</strong><br>";
        $html .= "&nbsp;&nbsp;• " . htmlspecialchars($conflito['usuario1']['sigla']) . " - " . htmlspecialchars($conflito['usuario1']['nome']) . "<br>";
        $html .= "&nbsp;&nbsp;• " . htmlspecialchars($conflito['usuario2']['sigla']) . " - " . htmlspecialchars($conflito['usuario2']['nome']) . "<br>";
        $html .= "<strong>Data do conflito:</strong> " . $conflito['data_inicio_conflito'] . " (" . $conflito['dias_conflito'] . " dia(s))<br>";
        $html .= "<strong>Data solicitada por " . htmlspecialchars($conflito['usuario1']['nome']) . ":</strong> " . $conflito['periodo_usuario1'] . "<br>";
        $html .= "<strong>Data solicitada por " . htmlspecialchars($conflito['usuario2']['nome']) . ":</strong> " . $conflito['periodo_usuario2'] . "<br>";
        $html .= "</div>";
    }

    return ['success'=>true,'html'=>$html];
}


?>