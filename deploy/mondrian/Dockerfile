# Build context: root repo (lihat deploy/docker-compose.yml)
# JPivot memakai javax.servlet dan JSTL lama, jadi pakai Tomcat 9 + Java 21.
# Jangan naik ke Tomcat 10+ (namespace jakarta.* akan membuat JPivot gagal).
FROM tomcat:9.0-jre21-temurin-jammy

RUN rm -rf /usr/local/tomcat/webapps/*

# Webapp Mondrian + JPivot (salinan dari XAMPP, sudah dirampingkan)
COPY deploy/mondrian/webapp/ /usr/local/tomcat/webapps/mondrian/
# Enam query BQ diambil langsung dari folder 05-dashboard di repo
COPY 05-dashboard/tomcat-mondrian/WEB-INF/queries/ /usr/local/tomcat/webapps/mondrian/WEB-INF/queries/

# Buang file yang tidak dipakai di server
RUN rm -rf "/usr/local/tomcat/webapps/mondrian/WEB-INF/datasources - Copy.xml" \
           /usr/local/tomcat/webapps/mondrian/WEB-INF/classes/foodmart \
           /usr/local/tomcat/webapps/mondrian/.gitkeep

# Tomcat berada di belakang proxy HTTPS (Caddy)
RUN sed -i 's#<Connector port="8080" protocol="HTTP/1.1"#<Connector port="8080" protocol="HTTP/1.1" scheme="https" secure="true" proxyPort="443"#' \
      /usr/local/tomcat/conf/server.xml

COPY deploy/mondrian/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 8080
ENTRYPOINT ["/entrypoint.sh"]
