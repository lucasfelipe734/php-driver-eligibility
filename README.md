# Verificação didática de idade

Pequeno exercício PHP derivado de um formulário escolar. A versão revisada valida todos os campos no servidor, permite somente categorias conhecidas e escapa os valores antes de exibi-los.

## Executar

Requer PHP 8.1 ou superior:

```sh
php -S 127.0.0.1:8000
```

Abra `http://127.0.0.1:8000`. A regra de 18 anos é apenas uma simplificação do exercício; não é orientação legal.

## Estado de validação

O ambiente desta auditoria não tem PHP CLI instalado, então não foi possível executar `php -l` nem testar os fluxos do formulário. Faça essa validação antes de apresentar o projeto.
