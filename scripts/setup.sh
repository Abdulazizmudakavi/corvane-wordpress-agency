#!/bin/sh
# Installs WordPress and builds the Corvane Studio demo site. Safe to run more than once.
# Usage (from the wordpress-agency folder):
#   docker compose up -d
#   docker compose run --rm cli sh /scripts/setup.sh
set -eu

SITE_URL="${SITE_URL:-http://localhost:8080}"
ADMIN_USER="${ADMIN_USER:-admin}"
ADMIN_PASSWORD="${ADMIN_PASSWORD:-corvane-local-only}"   # local development only
ADMIN_EMAIL="${ADMIN_EMAIL:-admin@corvane.example}"

echo "Waiting for the database..."
i=0
until wp db check >/dev/null 2>&1; do
  i=$((i + 1))
  if [ "$i" -gt 60 ]; then echo "Database not reachable"; exit 1; fi
  sleep 2
done

if ! wp core is-installed 2>/dev/null; then
  wp core install --url="$SITE_URL" --title="Corvane Studio" \
    --admin_user="$ADMIN_USER" --admin_password="$ADMIN_PASSWORD" \
    --admin_email="$ADMIN_EMAIL" --skip-email
fi

echo "Configuring site settings..."
wp option update blogdescription "Strategy, design and WordPress development"
wp option update timezone_string "Asia/Kolkata"
wp option update date_format "j F Y"
wp option update default_comment_status closed
wp option update blog_public 0   # local demo: ask search engines not to index
wp rewrite structure '/%postname%/' --hard

echo "Theme and plugins..."
wp theme activate corvane
wp plugin delete akismet hello >/dev/null 2>&1 || true
wp plugin is-installed contact-form-7 || wp plugin install contact-form-7
wp plugin activate contact-form-7

echo "Removing sample content..."
for id in $(wp post list --post_type=post,page --name=hello-world --field=ID) $(wp post list --post_type=page --name=sample-page --field=ID); do
  wp post delete "$id" --force
done

FORM_ID=$(wp eval-file /scripts/cf7-form.php)
echo "Contact form ID: $FORM_ID"

# create_or_update <slug> <title> <content-file> <menu-order>
create_or_update() {
  slug="$1"; title="$2"; file="$3"; order="$4"
  tmp="/tmp/$slug.html"
  sed "s/{{CF7_ID}}/$FORM_ID/g" "$file" > "$tmp"
  id=$(wp post list --post_type=page --name="$slug" --field=ID --format=ids)
  if [ -n "$id" ]; then
    wp post update "$id" "$tmp" --post_title="$title" --menu_order="$order" --post_status=publish >/dev/null
  else
    id=$(wp post create "$tmp" --post_type=page --post_title="$title" --post_name="$slug" --menu_order="$order" --post_status=publish --porcelain)
  fi
  echo "$id"
}

echo "Building pages..."
HOME_ID=$(create_or_update home "Home" /content/home.html 0)
create_or_update about "About" /content/about.html 1 >/dev/null
create_or_update services "Services" /content/services.html 2 >/dev/null
create_or_update portfolio "Portfolio" /content/portfolio.html 3 >/dev/null
create_or_update contact "Contact" /content/contact.html 4 >/dev/null

wp option update show_on_front page
wp option update page_on_front "$HOME_ID"
wp rewrite flush --hard

echo ""
echo "Done. Site: $SITE_URL   Admin: $SITE_URL/wp-admin   (user: $ADMIN_USER)"
