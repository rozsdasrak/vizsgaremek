using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.IO;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace Dealr
{
    public partial class frmhirdetesek : Form
    {
        void panelTorles()
        {
            txadid.Clear();
            txtitle.Clear();
            txdescription.Clear();
            txprice.Clear();
            txcity.Clear();
            txstatus.Clear();
            txviewcount.Clear();

            cbUser.SelectedIndex = -1;
            cbCategory.SelectedIndex = -1;
        }
        void felhasznalokBetoltese()
        {
            string lekerdezes = @"SELECT user_id, username FROM users";
            Adatbazis ab = new Adatbazis(lekerdezes);
            DataTable dt = new DataTable();
            dt.Load(ab.Dr);
            cbUser.DataSource = dt;
            cbUser.DisplayMember = "username";
            cbUser.ValueMember = "user_id";
            ab.lezaras();
        }
        void kategoriakBetoltese()
        {

            string lekerdezes = @"SELECT category_id, category_name FROM categories";
            Adatbazis ab = new Adatbazis(lekerdezes);
            DataTable dt = new DataTable();
            dt.Load(ab.Dr);
            cbCategory.DataSource = dt;
            cbCategory.DisplayMember = "category_name";
            cbCategory.ValueMember = "category_id";
            ab.lezaras();
        }
        void adatbetoltes()
        {
            string lekerdezes =
                   @"SELECT 
                    ads.ad_id,
                    users.username,
                    categories.category_name,
                    ads.title,
                    ads.description,
                    ads.price,
                    ads.city,
                    ads.status,
                    ads.view_count
                    FROM ads
                    JOIN users ON ads.user_id = users.user_id
                    JOIN categories ON ads.category_id = categories.category_id
                    WHERE ads.deleted_at IS NULL
                    ORDER BY ads.ad_id ASC";

            Adatbazis ab = new Adatbazis(lekerdezes);
            DataTable dt = new DataTable();
            dt.Load(ab.Dr);
            dgadatok.DataSource = dt;
            ab.lezaras();
        }

        void torles()
        {
            panelTorles();
            adatbetoltes();
        }

        public frmhirdetesek()
        {
            InitializeComponent();
            rbmod.Checked = true;
            adatbetoltes();
            felhasznalokBetoltese();
            kategoriakBetoltese();

        }

        private void rbmod_CheckedChanged_1(object sender, EventArgs e)
        {
            panel1.Visible = true;
            dgadatok.Enabled = true;
            txadid.Enabled = false;
            txstatus.Enabled = true;
            txviewcount.Enabled = false;
            cbUser.Enabled = false;
        }

        private void dgadatok_CellClick_1(object sender, DataGridViewCellEventArgs e)
        {
            if (e.RowIndex < 0) return;

            DataGridViewRow sor = dgadatok.Rows[e.RowIndex];

            txadid.Text = sor.Cells["ad_id"].Value.ToString();
            txtitle.Text = sor.Cells["title"].Value.ToString();
            txdescription.Text = sor.Cells["description"].Value.ToString();
            txprice.Text = sor.Cells["price"].Value.ToString();
            txcity.Text = sor.Cells["city"].Value.ToString();
            txstatus.Text = sor.Cells["status"].Value.ToString();
            txviewcount.Text = sor.Cells["view_count"].Value.ToString();

            cbUser.Text = sor.Cells["username"].Value.ToString();
            cbCategory.Text = sor.Cells["category_name"].Value.ToString();
        }

        private void btmentes_Click_1(object sender, EventArgs e)
        {
            if (string.IsNullOrEmpty(txadid.Text))
            {
                MessageBox.Show("Válassz ki egy hirdetést a listából a módosításhoz!");
                return;
            }

            if (txtitle.Text.Trim().Length < 5 || txtitle.Text.Trim().Length > 100)
            {
                MessageBox.Show("A hirdetés neve 5 és 100 karakter között kell legyen!");
                return;
            }

            if (txdescription.Text.Trim().Length < 20 || txdescription.Text.Trim().Length > 5000)
            {
                MessageBox.Show("A leírás minimum 20 és maximum 5000 karakter lehet!");
                return;
            }

            try { Convert.ToDouble(txprice.Text); }
            catch
            {
                MessageBox.Show("Az ár csak szám lehet!");
                return;
            }
            string userId = cbUser.SelectedValue.ToString();
            string categoryId = cbCategory.SelectedValue.ToString();

            string lekerdezes =
                "UPDATE ads SET " +
                "category_id='" + categoryId + "', " +
                "title='" + txtitle.Text.Replace("'", "''") + "', " +
                "description='" + txdescription.Text.Replace("'", "''") + "', " +
                "price='" + txprice.Text + "', " +
                "city='" + txcity.Text + "', " +
                "status='" + txstatus.Text + "' " +
                "WHERE ad_id='" + txadid.Text + "'";

            Adatbazis ab = new Adatbazis(lekerdezes);
            ab.lezaras();

            MessageBox.Show("Hirdetés sikeresen módosítva!");
            torles();
        }

        private void btelvet_Click(object sender, EventArgs e)
        {
            if (string.IsNullOrEmpty(txadid.Text))
            {
                MessageBox.Show("Nincs kiválasztva hirdetés!");
                return;
            }

            DialogResult valasz = MessageBox.Show(
                "Biztos véglegesen törlöd a hirdetést az adatbázisból?",
                "Végleges törlés",
                MessageBoxButtons.YesNo,
                MessageBoxIcon.Warning);

            if (valasz == DialogResult.Yes)
            {
                string sql = "DELETE FROM ads WHERE ad_id = " + txadid.Text;

                Adatbazis ab = new Adatbazis(sql);
                ab.lezaras();

                MessageBox.Show("A hirdetés véglegesen törölve lett!");

                torles();
            }
        }

        private void txSearch_TextChanged(object sender, EventArgs e)
        {
            if (dgadatok.DataSource == null) return;

            DataTable dt = dgadatok.DataSource as DataTable;
            if (dt == null) return;

            dt.DefaultView.RowFilter =
                $"title LIKE '%{txSearch.Text}%' OR " +
                $"username LIKE '%{txSearch.Text}%' OR " +
                $"status LIKE '%{txSearch.Text}%' OR " +
                $"city LIKE '%{txSearch.Text}%' OR " +
                $"category_name LIKE '%{txSearch.Text}%'";
        }
    }
}
