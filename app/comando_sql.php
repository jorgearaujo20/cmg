<?php

    //Como excluir registros que tem id_veiculo e data repetidos
    
    /* DELETE t1 FROM lista_motorista_veiculo_os t1 JOIN ( SELECT id_veiculo, data, MIN(id) AS min_id FROM lista_motorista_veiculo_os GROUP BY id_veiculo, data HAVING COUNT(*) > 1 ) AS t2 ON t1.id_veiculo = t2.id_veiculo AND t1.data = t2.data AND t1.id > t2.min_id; */

    //Mostrando os registros duplicados 

    /* SELECT id_veiculo, data, COUNT(*) as total
        FROM lista_motorista_veiculo_os
        WHERE id_veiculo IS NOT NULL AND data IS NOT NULL
        GROUP BY id_veiculo, data
        HAVING COUNT(*) > 1; */


        /* 
        // 6. Configurações do domPDF
            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true); // Habilita o carregamento de imagens remotas (se houver)
            // Para melhorar a renderização de caracteres especiais ou fontes
            $options->set('defaultFont', 'dejavu sans'); // Pode ser necessário instalar fontes no dompdf se caracteres não aparecerem corretamente

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);

            // (Opcional) Definir o tamanho do papel e a orientação
            // 'A4' ou 'Letter', 'portrait' ou 'landscape'
            // 'landscape' é essencial para caber mais colunas
            $dompdf->setPaper('A4', 'landscape');

            // 7. Renderizar o HTML em PDF
            $dompdf->render();

            // 8. Enviar o PDF para o navegador ou salvar em arquivo
            $dompdf->stream("relatorio_ordens_servico.pdf", ["Attachment" => false]); // false para exibir no navegador
        */

        /*#############################################################################################
        ################################################################################################
            Calculo das diarias dos veículos

             $query = 'WHERE (date(os.created) BETWEEN "2025-05-01" AND "2025-05-5") ORDER BY os.id ASC';

       $sql = mysqli_query($conn,"SELECT os.id,os.created,c.nome cidade,os.solicitante
                                   FROM ordem_servicos os
                                        INNER JOIN cidades c ON c.id = os.id_cidade $query");

           echo '<table>
                    <tr>
                       <th>Missão</th>';  
                       
            foreach (modeloVeiculo($conn,$query) as $value) {
                echo '<th style="font-size:8px">'.$value['modelo'].'</th>';                
            }

                echo '</tr>';

       while($row = mysqli_fetch_assoc($sql)){

               echo '<tr>
                       <td>'.$row['id'].' - '.$row['solicitante'].' - '.$row['cidade'].'</td>';
               foreach (contaVeiculos($conn,$row['id']) as $value) {
                 if($value == ''){
                    echo '<td></td>';
                 }else{
                    echo '<td>'.$value.'</td>';
                 }
                  
               } 
               echo '</tr>';

       }

         echo '</table>';

         function modeloVeiculo($conn,$query){
             $sql = mysqli_query($conn,"SELECT os.id,os.created
                                        FROM ordem_servicos os
                                               INNER JOIN cidades c ON c.id = os.id_cidade $query");
               while($row = mysqli_fetch_assoc($sql)){
                 $sql1 = mysqli_query($conn,"SELECT v.modelo,v.id
                                             FROM lista_motorista_veiculo_os lmvo
                                                  INNER JOIN veiculos v ON v.id = lmvo.id_veiculo
                                             WHERE lmvo.id_os = '".$row['id']."' ORDER BY v.modelo ASC");
                    while($row1 = mysqli_fetch_assoc($sql1)){
                        $dados[] = $row1;
                    }
               }

                $unicos = [];
                $ids_vistos = [];

                foreach ($dados as $item) {
                    if (!in_array($item['modelo'], $ids_vistos)) {
                        $unicos[] = $item;
                        $ids_vistos[] = $item['modelo'];
                    }
                }                

               return $unicos;
         }

         function contarChaveArray($array,$chave){
            $contagem = [];
            foreach ($array as $elemento) {
                $valor = $elemento[$chave];
                if(!isset($contagem[$valor])){
                    $contagem[$valor] = 0;
                }
                $contagem[$valor]++;
            }
            return $contagem;
         }

         function contaVeiculos($conn,$id){
            $sql = mysqli_query($conn,"SELECT v.id
                                        FROM lista_motorista_veiculo_os lmvo
                                               INNER JOIN veiculos v ON v.id = lmvo.id_veiculo
                                        WHERE lmvo.id_os = '$id' ORDER BY v.modelo ASC");
                if(mysqli_num_rows($sql) <= 0){
                    $contagem = [];
                }else{
                    while($row = mysqli_fetch_assoc($sql)){
                        $dados[] = $row;
                    }
                    $contagem = contarChaveArray($dados,'id');
                }
             
            return $contagem;
         }
        
        */

        /* 
            ##############################################################################################
            ##############################################################################################
            Fazendo os calculos dos KM rodadas do Veículos Por mês e ano

            WITH km_mensal AS (
                SELECT 
                    id_veiculo,
                    EXTRACT(YEAR FROM created) AS ano,
                    EXTRACT(MONTH FROM created) AS mes,
                    MIN(km_saida) AS km_inicial_mes,
                    MAX(km_chegada) AS km_final_mes,
                    MAX(km_chegada) - MIN(km_saida) AS km_rodados_mes
                FROM 
                    km_veiculos
                WHERE 
                    km_chegada IS NOT NULL
                    AND km_chegada >= km_saida  -- Filtra registros inconsistentes
                GROUP BY 
                    id_veiculo, EXTRACT(YEAR FROM created), EXTRACT(MONTH FROM created)
            )

            SELECT 
                id_veiculo,
                ano,
                mes,
                km_inicial_mes,
                km_final_mes,
                km_rodados_mes,
                SUM(km_rodados_mes) OVER (PARTITION BY id_veiculo) AS km_total_anual
            FROM 
                km_mensal
            ORDER BY 
                id_veiculo, ano, mes;
        */

        /* 
        ##############################################################################################
            ##############################################################################################
            Fazendo os calculos dos KM rodadas do Veículos 

            $sql1 = mysqli_query($conn,"SELECT 
                                                    id_veiculo,
                                                    MIN(km_saida) AS km_inicial,
                                                    MAX(km_chegada) AS km_final,
                                                    MAX(km_chegada) - MIN(km_saida) AS km_rodados
                                                FROM 
                                                    km_veiculos
                                                WHERE 
                                                    id_veiculo = '".$row['id']."' AND id_deslocamento <> 4 AND id_deslocamento <> 5 AND
                                                    km_chegada IS NOT NULL
                                                GROUP BY 
                                                    id_veiculo
                                                ORDER BY 
                                                    id_veiculo;");
                $row1 = mysqli_fetch_assoc($sql1);
        
        */


        ///PROCURANDO REGISTROS REPETIDOS
                /* SELECT av1.* 
                    FROM avaria_veiculos av1
                    INNER JOIN (
                        SELECT 
                            id_km_veiculo, 
                            MAX(id) as max_id
                        FROM avaria_veiculos
                        GROUP BY id_km_veiculo
                        HAVING COUNT(*) > 1
                    ) av2 ON av1.id_km_veiculo = av2.id_km_veiculo
                    WHERE av1.id < av2.max_id; */

        //Excluindo os registros e deixando somente um 

            /* 
            DELETE av1 FROM avaria_veiculos av1
            INNER JOIN (
                SELECT 
                    id_km_veiculo, 
                    MIN(id) as min_id
                FROM avaria_veiculos
                GROUP BY id_km_veiculo
                HAVING COUNT(*) > 1
            ) av2 ON av1.id_km_veiculo = av2.id_km_veiculo
            WHERE av1.id > av2.min_id
            */

?>