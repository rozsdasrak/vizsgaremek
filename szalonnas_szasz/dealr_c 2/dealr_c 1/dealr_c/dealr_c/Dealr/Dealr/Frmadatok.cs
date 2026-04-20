using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace Dealr
{
    public partial class frmugyfel : Form
    {
        bool IsUserActive(string userId)
        {
            string sql = "SELECT user_status FROM users WHERE user_id=" + userId;
            Adatbazis ab = new Adatbazis(sql);

            if (ab.Dr.Read())
            {
                string status = ab.Dr["user_status"].ToString();
                ab.lezaras();
                return status == "active";
            }

            ab.lezaras();
            return false;
        }
        bool IsValidPassword(string password)
        {
            if (password.Length < 8) return false;

            bool hasLower = password.Any(char.IsLower);
            bool hasUpper = password.Any(char.IsUpper);
            bool hasDigit = password.Any(char.IsDigit);
            bool hasSpecial = password.Any(ch => !char.IsLetterOrDigit(ch));

            return hasLower && hasUpper && hasDigit && hasSpecial;
        }
        void adatbetoltes(string keres = "")
        {
            dgadatok.Rows.Clear();

            string sql = "SELECT * FROM users WHERE deleted_at IS NULL ";

            if (!string.IsNullOrEmpty(keres))
            {
                sql += "AND (username LIKE '%" + keres + "%' " +
                       "OR email LIKE '%" + keres + "%' " +
                       "OR role LIKE '%" + keres + "%' " +
                       "OR user_status LIKE '%" + keres + "%' " +
                       "OR phone LIKE '%" + keres + "%') ";
            }

            sql += "ORDER BY user_id ASC";

            Adatbazis ab = new Adatbazis(sql);

            while (ab.Dr.Read())
            {
                dgadatok.Rows.Add(
                    ab.Dr["user_id"],
                    ab.Dr["username"],
                    ab.Dr["email"],
                    ab.Dr["password"],
                    ab.Dr["phone"],
                    ab.Dr["city"],
                    ab.Dr["role"],
                    ab.Dr["user_status"]
                );
            }

            ab.lezaras();
        }



        void torles()
        {
            txid.Clear();
            txusername.Clear();
            txemail.Clear();
            txphone.Clear();
            txcity.Clear();
            txpassword.Clear();

            cbrole.SelectedIndex = -1;
            cbstatus.SelectedIndex = -1;

            txid.Visible = false;
        }

        public frmugyfel()
        {
            InitializeComponent();
            rbujfelvi.Checked = true;
            adatbetoltes();
        }

        private void rbujfelvi_CheckedChanged_1(object sender, EventArgs e)
        {
            panel1.Visible = true;
            dgadatok.Enabled = false;

            txid.Visible = false;
            lbazon.Visible = false;

            // minden engedélyezve
            txusername.Enabled = true;
            txemail.Enabled = true;
            txphone.Enabled = true;
            txcity.Enabled = true;
            txpassword.Enabled = true;

            cbrole.Enabled = true;
            cbstatus.Enabled = false;
            txid.Visible = false;
            txid.Enabled = false;
            txid.ReadOnly = true;

            cbstatus.Text = "active";

            torles();
        }

        private void rbmod_CheckedChanged_1(object sender, EventArgs e)
        {
            panel1.Visible = true;
            dgadatok.Enabled = true;

            txid.Visible = true;
            lbazon.Visible = true;

            // CSAK EZ A KETTŐ SZERKESZTHETŐ
            cbrole.Enabled = true;
            cbstatus.Enabled = true;

            
            txusername.Enabled = false;
            txemail.Enabled = false;
            txphone.Enabled = false;
            txcity.Enabled = false;
            txpassword.Enabled = false;
            txid.Visible = true;
            txid.Enabled = false;
            txid.ReadOnly = true;
            lbazon.Visible = true;
        }

        private void dgadatok_CellClick_1(object sender, DataGridViewCellEventArgs e)
        {
            if (e.RowIndex < 0) return;

            DataGridViewRow sor = dgadatok.Rows[e.RowIndex];
            if (sor.Cells["user_id"].Value == null) return;

            txid.Text = sor.Cells["user_id"].Value.ToString();

            txusername.Text = sor.Cells["username"].Value.ToString();
            txemail.Text = sor.Cells["email"].Value.ToString();
            txphone.Text = sor.Cells["phone"].Value.ToString();
            txcity.Text = sor.Cells["city"].Value.ToString();

            cbrole.Text = sor.Cells["role"].Value.ToString();
            cbstatus.Text = sor.Cells["user_status"].Value.ToString();

            txpassword.Clear();

            panel1.Visible = true;

           
            cbrole.Enabled = true;
            cbstatus.Enabled = true;

            
            txusername.Enabled = false;
            txemail.Enabled = false;
            txphone.Enabled = false;
            txcity.Enabled = false;
            txpassword.Enabled = false;
            txid.Enabled = false;
            txid.ReadOnly = true;
            txid.Visible = true;
        }

        private void btmentes_Click_1(object sender, EventArgs e)
        {
            string lekerdezes;
            Adatbazis ab;

            if (rbujfelvi.Checked || !string.IsNullOrEmpty(txpassword.Text))
            {
                if (!IsValidPassword(txpassword.Text))
                {
                    MessageBox.Show("A jelszó nem megfelelő!\nMin. 8 karakter, kis- és nagybetű, szám és speciális karakter szükséges.");
                    txpassword.Focus();
                    return;
                }
            }
            if (rbmod.Checked && string.IsNullOrEmpty(txid.Text))
            {
                MessageBox.Show("Előbb válassz ki egy felhasználót!");
                return;
            }
            if (rbmod.Checked)
            {
                // extra védelem
                if (txusername.Enabled == true)
                {
                    MessageBox.Show("Csak role és status módosítható!");
                    return;
                }
            }

            if (txusername.TextLength == 0 || txemail.TextLength == 0 || txphone.TextLength == 0)
            {
                MessageBox.Show("Hiányzó adatok!");
                return;
            }

            if (!txemail.Text.Contains("@") || !txemail.Text.Contains("."))
            {
                MessageBox.Show("Hibás email!");
                return;
            }
            if (cbrole.SelectedIndex == -1)
            {
                MessageBox.Show("Válassz szerepkört (user vagy admin)!");
                cbrole.Focus();
                return;
            }
            if (cbstatus.SelectedIndex == -1)
            {
                MessageBox.Show("Válassz status-t (active vagy inactive)!");
                return;
            }

            string phone = txphone.Text.Trim();

            if (!(phone.StartsWith("+36") || phone.StartsWith("06")))
            {
                MessageBox.Show("Csak +36 vagy 06 lehet!");
                return;
            }

            string digits = phone.Replace("+36", "").Replace("06", "");

            if (!digits.All(char.IsDigit))
            {
                MessageBox.Show("Csak szám lehet!");
                return;
            }

            // ───────── INSERT ─────────
            if (rbujfelvi.Checked)
            {
                string hashedPassword = BCrypt.Net.BCrypt.HashPassword(txpassword.Text);

                lekerdezes =
                    "INSERT INTO users(username,email,password,phone,city,role,user_status,created_at) VALUES('" +
                    txusername.Text + "','" +
                    txemail.Text + "','" +
                    hashedPassword + "','" +
                    txphone.Text + "','" +
                    txcity.Text + "','" +
                    cbrole.Text + "','active',NOW())";

                ab = new Adatbazis(lekerdezes);
                ab.lezaras();

                MessageBox.Show("Sikeres mentés!");
            }

            // ───────── UPDATE ─────────
            else
            {
                string sql;

                if (!string.IsNullOrEmpty(txpassword.Text))
                {
                    string hashedPassword = BCrypt.Net.BCrypt.HashPassword(txpassword.Text);

                    sql =
                    "UPDATE users SET " +
                    "role='" + cbrole.Text + "'," +
                    "user_status='" + cbstatus.Text + "' " +
                    "WHERE user_id='" + txid.Text + "'";

                    Adatbazis ab2 = new Adatbazis(sql);
                    ab2.lezaras();

                    MessageBox.Show("Jogosultság / státusz frissítve!");
                }
                else
                {
                    sql =
                    "UPDATE users SET " +
                    "username='" + txusername.Text + "'," +
                    "email='" + txemail.Text + "'," +
                    "phone='" + txphone.Text + "'," +
                    "city='" + txcity.Text + "'," +
                    "role='" + cbrole.Text + "'," +
                    "user_status='" + cbstatus.Text + "' " +
                    "WHERE user_id='" + txid.Text + "'";
                }

                ab = new Adatbazis(sql);
                ab.lezaras();

                MessageBox.Show("Sikeres módosítás!");
            }

            adatbetoltes();
            torles();
        }

        private void btelvet_Click(object sender, EventArgs e)
        {
            if (txid.Text == "")
            {
                MessageBox.Show("Nincs kiválasztva!");
                return;
            }

            DialogResult valasz = MessageBox.Show(
                "Biztosan törlöd a felhasználót? Ez véglegesen törli az adatbázisból!",
                "Figyelmeztetés",
                MessageBoxButtons.YesNo,
                MessageBoxIcon.Warning);

            if (valasz == DialogResult.Yes)
            {
                string sql = "DELETE FROM users WHERE user_id = " + txid.Text;

                Adatbazis ab = new Adatbazis(sql);
                ab.lezaras();

                MessageBox.Show("Felhasználó véglegesen törölve!");
                adatbetoltes();
                torles();
            }
            else
            {
                MessageBox.Show("Törlés megszakítva.");
            }
        }

        private void txsearch_TextChanged(object sender, EventArgs e)
        {
            adatbetoltes(txsearch.Text);
        }
    }
}
