#!/bin/bash

SOURCE_FILE="/app_data/save.json"
REPO_DIR="/sync/repo"
DEST_FILE="$REPO_DIR/data-zizi-pokeb.json"

# Konfigurasi identitas Git
git config --global user.name "ltjastray"
git config --global user.email "ltjastray@gmail.com"

echo "Cloning repository..."
# Melakukan clone menggunakan Token (Ganti token Anda jika sudah di-regenerate)
git clone "https://${GITHUB_TOKEN}@github.com/${GITHUB_REPO}.git" $REPO_DIR

sync_to_github() {
    echo "Mendeteksi perubahan, menyiapkan sinkronisasi ke GitHub..."
    cd $REPO_DIR
    
    # Ambil update terbaru dari github jika ada
    git pull origin $BRANCH
    
    # Copy file JSON terbaru ke dalam folder repo lokal
    cp $SOURCE_FILE $DEST_FILE
    
    # Cek apakah file benar-benar berubah
    if [[ -n $(git status -s) ]]; then
        git add data-zizi-pokeb.json
        git commit -m "Auto-sync: Update data-zizi-pokeb.json"
        git push origin $BRANCH
        echo "Push berhasil!"
    else
        echo "Tidak ada perubahan data yang perlu di-push."
    fi
}

# Lakukan sinkronisasi pertama kali saat container menyala
sync_to_github

# Pantau perubahan file save.json secara terus-menerus
echo "Menunggu perubahan pada $SOURCE_FILE..."
while true; do
    # Tunggu sampai ada event write/modify pada file
    inotifywait -e close_write,moved_to,modify $SOURCE_FILE
    
    # Beri jeda 2 detik (debounce) agar tidak double-push jika aplikasi menulis berulang kali
    sleep 2 
    
    sync_to_github
done
