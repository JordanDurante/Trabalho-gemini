# Usa uma imagem oficial do PHP com o servidor Apache embutido
FROM php:8.2-apache

# O diretório de trabalho padrão para o Apache é /var/www/html
# Copia todos os arquivos do seu projeto para dentro do contêiner
COPY . /var/www/html/

# Habilita o módulo de reescrita do Apache (boa prática para URLs amigáveis)
RUN a2enmod rewrite

# Expõe a porta 80, que é a porta padrão do Apache
EXPOSE 80
