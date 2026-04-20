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
    public partial class Frmfo : Form
    {
        private bool isLoggedIn = false;
        public Frmfo()
        {
            InitializeComponent();
            // Alapértelmezett állapot: bejelentkezés aktív, kijelentkezés tiltva
            bejelentkezésToolStripMenuItem.Enabled = true;
            kilépésToolStripMenuItem.Enabled = false;
        }

        private void bejelentkezésToolStripMenuItem_Click(object sender, EventArgs e)
        {
            using (Frmlogin loginAblak = new Frmlogin())
            {
                if (loginAblak.ShowDialog() == DialogResult.OK)
                {
                    isLoggedIn = true;

                    // Állapotváltás: most már be van lépve
                    bejelentkezésToolStripMenuItem.Enabled = false; // Nem tud újra belépni
                    kilépésToolStripMenuItem.Enabled = true;        // Most már ki tud lépni
                }
            }
        }

        private void felhasználókKezeléseToolStripMenuItem_Click(object sender, EventArgs e)
        {
            if (isLoggedIn)
            {
                frmugyfel adatForm = new frmugyfel();
                adatForm.Show();
            }
            else
            {
                MessageBox.Show("A funkció eléréséhez előbb be kell jelentkezned!", "Hiba", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            }
        }

        private void hirdetésekKezeléseToolStripMenuItem_Click(object sender, EventArgs e)
        {
            if (isLoggedIn)
            {
                frmhirdetesek adatForm = new frmhirdetesek();
                adatForm.Show();
            }
            else
            {
                MessageBox.Show("A hirdetések kezeléséhez jelentkezz be!", "Bejelentkezés szükséges", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            }
        }

        private void kilépésToolStripMenuItem_Click(object sender, EventArgs e)
        {
            // Kijelentkezés folyamata
            isLoggedIn = false;

            // Állapot visszaállítása
            bejelentkezésToolStripMenuItem.Enabled = true;  // Újra beléphet
            kilépésToolStripMenuItem.Enabled = false;       // Nem tud újra kilépni, amíg be nem lép

            MessageBox.Show("Sikeresen kijelentkeztél!", "Infó");
        }
    }
}
