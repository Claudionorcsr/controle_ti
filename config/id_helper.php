<?php

function mapa_recursos_id()
{
    return [
        'categorias' => ['Categoria', 'id_categoria'],
        'departamentos' => ['Departamento', 'id_depart'],
        'descartes' => ['Descarte', 'id_descarte'],
        'equipamentos' => ['Equipamento', 'id_equip'],
        'fornecedores' => ['Fornecedor', 'id_fornecedor'],
        'historicos' => ['Historico_status', 'id_historico'],
        'manutencoes' => ['Manutencao', 'id_manutencao'],
        'oms' => ['OM', 'id_om'],
        'permissoes' => ['Permissao', 'id_permissao'],
        'regionais' => ['Regional', 'id_regional'],
        'subdepartamentos' => ['SubDepartamento', 'id_subdepart']
    ];
}

function obter_proximo_id(PDO $pdo, $recurso)
{
    $mapa = mapa_recursos_id();
    if (!isset($mapa[$recurso])) {
        throw new InvalidArgumentException('Recurso sem configuração de ID.');
    }

    [$tabela, $campoId] = $mapa[$recurso];
    $sql = sprintf(
        'SELECT COALESCE(MAX(CAST(`%s` AS UNSIGNED)), 0) + 1 FROM `%s`',
        $campoId,
        $tabela
    );

    return (int) $pdo->query($sql)->fetchColumn();
}
