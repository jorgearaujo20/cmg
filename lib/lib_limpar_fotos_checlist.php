<?php

        function limparFotosChecklist($conn){

            echo date('d-m-Y').'<br>';
            echo date('d-m-Y',strtotime("-4 months")).'<br>';

        $data_current = date('Y-m-d');
        echo strtotime($data_current).'<br>';
        echo strtotime("-4 months").'<br>';
        $data_vencimento = strtotime("-4 months");

        $root = '../app/carga_veiculo/foto_veiculo';
        $path = scandir($root);

        foreach ($path as $value) {
            if ($value === '.' || $value === '..') continue;
            
            $sql = mysqli_query($conn,"SELECT km.id,date(km.created) as data 
                                    FROM km_veiculos km
                                    WHERE km.id = '$value'");
            $row = mysqli_fetch_assoc($sql);
                $sql0 = mysqli_query($conn,"SELECT * FROM sinistros
                                            WHERE id_km_veiculo = '".$row['id']."'");
                if(mysqli_num_rows($sql0) <= 0){
                    $sql1 = mysqli_query($conn,"SELECT * FROM avaria_veiculos
                                                WHERE id_km_veiculo = '".$row['id']."'");
                    if(mysqli_num_rows($sql1) <= 0){
                            $data_bd = $row['data'];
                            $data_bd = strtotime($data_bd);

                            if($data_bd < $data_vencimento){
                                //echo 'pasta: '.$row['id'].' data: '.$row['data'].'<br>';
                                $caminhoCompleto = $root . DIRECTORY_SEPARATOR . $value;

                                if (is_dir($caminhoCompleto)) {                                    
                                        apagarDiretorioRecursivo($caminhoCompleto);
                                        //echo "Diretório excluído: //$caminhoCompleto\n<br>";                                    
                                }

                            }
                    }
                }              
            } 
        
        }

        // Função para apagar diretório com todos os arquivos
            function apagarDiretorioRecursivo($dir) {
                $itens = array_diff(scandir($dir), ['.', '..']);
                foreach ($itens as $item) {
                    $caminho = "$dir/$item";
                    is_dir($caminho) ? apagarDiretorioRecursivo($caminho) : unlink($caminho);
                }
                return rmdir($dir);
            }


            //Funçao compactar os diretorios para backup
            function compactarDiretorio($dirOrigem, $arquivoDestinoZip) {
                $zip = new ZipArchive();
                if ($zip->open($arquivoDestinoZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                    return false;
                }
            
                $dirOrigem = realpath($dirOrigem);
            
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($dirOrigem),
                    RecursiveIteratorIterator::LEAVES_ONLY
                );
            
                foreach ($files as $nome => $file) {
                    if (!$file->isDir()) {
                        $caminhoArquivo = $file->getRealPath();
                        $caminhoRelativo = substr($caminhoArquivo, strlen($dirOrigem) + 1);
                        $zip->addFile($caminhoArquivo, $caminhoRelativo);
                    }
                }
            
                return $zip->close();
            }


?>