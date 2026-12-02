<?php
    
    include_once __DIR__ . '/../config/config.php';
    // ATENÇÃO: config/connect.php agora deve prover $conexao_mysqli nativa, não $pdo
    include_once __DIR__ . '/../config/connect.php'; 
    include_once __DIR__ . '/../assets/dompdf/vendor/autoload.php';
    include_once __DIR__ . '/../config/deepseek_functions.php';
    include_once __DIR__ . '/../assets/guzzlehttp/vendor/autoload.php';

/*$sql = mysqli_query($conn,"SELECT * FROM km_veiculos 
                                   WHERE MONTH(created) BETWEEN 6 AND 8 
                                   AND YEAR(created) = YEAR(CURDATE())");

        $baseDir = './carga_veiculo/foto_veiculo';

        while($row = mysqli_fetch_assoc($sql)){
             //echo $row['id'].' - '.date($row['created']).'<br>';
             $dir = $baseDir.'/'.$row['id'];
             //echo $dir.'<br>';
             if(!verificacaoSinistro($conn,$row['id'])){
                if(!verificacaoAvaria($conn,$row['id'])){
                    if (is_dir($dir)) {
                        // Função para excluir pasta com todos os arquivos dentro
                        $files = new RecursiveIteratorIterator(
                                new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
                                RecursiveIteratorIterator::CHILD_FIRST
                        );

                        foreach ($files as $file) {
                            if ($file->isDir()) {
                                rmdir($file->getRealPath());
                            } else {
                                unlink($file->getRealPath());
                            }
                        }
                        // Exclui a pasta depois de limpar
                        rmdir($dir);

                        echo "Pasta removida: " . $dir . "<br>";
                    }
                }                
             }
        }

        function verificacaoSinistro($conn,$id_km){
            $sql = mysqli_query($conn,"SELECT * FROM sinistros
                                       WHERE id_km_veiculo = '$id_km'");
                if(mysqli_num_rows($sql) <= 0){
                    return false;
                }else{
                    return true;
                }
        }

        function verificacaoAvaria($conn,$id_km){
            $sql = mysqli_query($conn,"SELECT * FROM avaria_veiculos
                                       WHERE id_km_veiculo = '$id_km'");
                if(mysqli_num_rows($sql) <= 0){
                    return false;
                }else{
                    return true;
                }
        }
       