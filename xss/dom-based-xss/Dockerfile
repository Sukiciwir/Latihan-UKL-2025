FROM nginx:alpine

# Copy website
COPY www/ /usr/share/nginx/html/

# Flag di root container (hanya root bisa baca)
RUN echo "UKL2025TKJ{d0m_x55_1s_cl13nt_s1d3}" > /flag.txt && \
    chmod 600 /flag.txt

EXPOSE 80