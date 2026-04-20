using MySql.Data.MySqlClient;
using Org.BouncyCastle.Crypto.Generators;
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
    public partial class Frmlogin : Form
    {
        public Frmlogin()
        {
            InitializeComponent();
        }

        private void btlogin_Click(object sender, EventArgs e)
        {
            string mysqlconn = "server=localhost;user=root;database=dealr;password=";
            MySqlConnection mySqlConnection = new MySqlConnection(mysqlconn);

            string username = txemail.Text.Trim();
            string password = txpassword.Text;

            if (String.IsNullOrEmpty(username) || String.IsNullOrEmpty(password))
            {
                MessageBox.Show("Nem hagyhatsz üresen mezőt!", "Figyelmeztetés",
                    MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            mySqlConnection.Open();

            MySqlCommand cmd = new MySqlCommand(
                "SELECT password, role FROM users WHERE email = @email",
                mySqlConnection);

            cmd.Parameters.AddWithValue("@email", username); // biztonság a feltörés ellen

            MySqlDataReader dr = cmd.ExecuteReader();

            if (dr.Read())
            {
                string hashedPassword = dr["password"].ToString();
                string role = dr["role"].ToString();

                if (BCrypt.Net.BCrypt.Verify(password, hashedPassword))
                {
                    
                    if (role != "admin")
                    {
                        MessageBox.Show("Nincs jogosultság! Kizárólag admin léphet be!",
                            "Hozzáférés megtagadva",
                            MessageBoxButtons.OK,
                            MessageBoxIcon.Warning);

                        txpassword.Clear();
                        txpassword.Focus();
                    }
                    else
                    {
                        MessageBox.Show($"Sikeres admin belépés: {username}",
                            "Üdvözöllek!",
                            MessageBoxButtons.OK,
                            MessageBoxIcon.Information);

                        this.DialogResult = DialogResult.OK;
                        this.Close();
                    }
                }
                else
                {
                    MessageBox.Show("Hibás jelszó!", "Hiba",
                        MessageBoxButtons.OK, MessageBoxIcon.Error);

                    txpassword.Clear();
                    txpassword.Focus();
                }
            }
            else
            {
                MessageBox.Show("Nincs ilyen felhasználó!", "Hiba",
                    MessageBoxButtons.OK, MessageBoxIcon.Error);

                txemail.Clear();
                txemail.Focus();
            }

            dr.Close();
            mySqlConnection.Close();
        }

        private void label1_Click(object sender, EventArgs e)
        {

        }
    }
}
