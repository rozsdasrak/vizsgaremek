namespace Dealr
{
    partial class frmugyfel
    {
        /// <summary>
        /// Required designer variable.
        /// </summary>
        private System.ComponentModel.IContainer components = null;

        /// <summary>
        /// Clean up any resources being used.
        /// </summary>
        /// <param name="disposing">true if managed resources should be disposed; otherwise, false.</param>
        protected override void Dispose(bool disposing)
        {
            if (disposing && (components != null))
            {
                components.Dispose();
            }
            base.Dispose(disposing);
        }

        #region Windows Form Designer generated code

        /// <summary>
        /// Required method for Designer support - do not modify
        /// the contents of this method with the code editor.
        /// </summary>
        private void InitializeComponent()
        {
            this.dgadatok = new System.Windows.Forms.DataGridView();
            this.groupBox1 = new System.Windows.Forms.GroupBox();
            this.rbmod = new System.Windows.Forms.RadioButton();
            this.rbujfelvi = new System.Windows.Forms.RadioButton();
            this.panel1 = new System.Windows.Forms.Panel();
            this.label7 = new System.Windows.Forms.Label();
            this.label6 = new System.Windows.Forms.Label();
            this.btelvet = new System.Windows.Forms.Button();
            this.btmentes = new System.Windows.Forms.Button();
            this.txcity = new System.Windows.Forms.TextBox();
            this.txphone = new System.Windows.Forms.TextBox();
            this.txemail = new System.Windows.Forms.TextBox();
            this.txusername = new System.Windows.Forms.TextBox();
            this.label5 = new System.Windows.Forms.Label();
            this.label4 = new System.Windows.Forms.Label();
            this.label3 = new System.Windows.Forms.Label();
            this.label2 = new System.Windows.Forms.Label();
            this.user_id = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.username = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.email = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.password = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.phone = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.city = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.role = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.user_status = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.txid = new System.Windows.Forms.TextBox();
            this.lbazon = new System.Windows.Forms.Label();
            this.label1 = new System.Windows.Forms.Label();
            this.txpassword = new System.Windows.Forms.TextBox();
            this.cbrole = new System.Windows.Forms.ComboBox();
            this.cbstatus = new System.Windows.Forms.ComboBox();
            this.label8 = new System.Windows.Forms.Label();
            this.txsearch = new System.Windows.Forms.TextBox();
            ((System.ComponentModel.ISupportInitialize)(this.dgadatok)).BeginInit();
            this.groupBox1.SuspendLayout();
            this.panel1.SuspendLayout();
            this.SuspendLayout();
            // 
            // dgadatok
            // 
            this.dgadatok.ColumnHeadersHeightSizeMode = System.Windows.Forms.DataGridViewColumnHeadersHeightSizeMode.AutoSize;
            this.dgadatok.Columns.AddRange(new System.Windows.Forms.DataGridViewColumn[] {
            this.user_id,
            this.username,
            this.email,
            this.password,
            this.phone,
            this.city,
            this.role,
            this.user_status});
            this.dgadatok.Location = new System.Drawing.Point(4, 11);
            this.dgadatok.Margin = new System.Windows.Forms.Padding(2);
            this.dgadatok.Name = "dgadatok";
            this.dgadatok.RowHeadersWidth = 51;
            this.dgadatok.Size = new System.Drawing.Size(827, 444);
            this.dgadatok.TabIndex = 4;
            this.dgadatok.CellClick += new System.Windows.Forms.DataGridViewCellEventHandler(this.dgadatok_CellClick_1);
            // 
            // groupBox1
            // 
            this.groupBox1.Controls.Add(this.rbmod);
            this.groupBox1.Controls.Add(this.rbujfelvi);
            this.groupBox1.Location = new System.Drawing.Point(873, 12);
            this.groupBox1.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.groupBox1.Name = "groupBox1";
            this.groupBox1.Padding = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.groupBox1.Size = new System.Drawing.Size(364, 68);
            this.groupBox1.TabIndex = 6;
            this.groupBox1.TabStop = false;
            // 
            // rbmod
            // 
            this.rbmod.AutoSize = true;
            this.rbmod.Location = new System.Drawing.Point(9, 33);
            this.rbmod.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.rbmod.Name = "rbmod";
            this.rbmod.Size = new System.Drawing.Size(84, 17);
            this.rbmod.TabIndex = 1;
            this.rbmod.TabStop = true;
            this.rbmod.Text = "Módosítás";
            this.rbmod.UseVisualStyleBackColor = true;
            this.rbmod.CheckedChanged += new System.EventHandler(this.rbmod_CheckedChanged_1);
            // 
            // rbujfelvi
            // 
            this.rbujfelvi.AutoSize = true;
            this.rbujfelvi.Location = new System.Drawing.Point(9, 10);
            this.rbujfelvi.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.rbujfelvi.Name = "rbujfelvi";
            this.rbujfelvi.Size = new System.Drawing.Size(86, 17);
            this.rbujfelvi.TabIndex = 0;
            this.rbujfelvi.TabStop = true;
            this.rbujfelvi.Text = "Új felvitele";
            this.rbujfelvi.UseVisualStyleBackColor = true;
            this.rbujfelvi.CheckedChanged += new System.EventHandler(this.rbujfelvi_CheckedChanged_1);
            // 
            // panel1
            // 
            this.panel1.Controls.Add(this.txsearch);
            this.panel1.Controls.Add(this.label8);
            this.panel1.Controls.Add(this.cbstatus);
            this.panel1.Controls.Add(this.cbrole);
            this.panel1.Controls.Add(this.txpassword);
            this.panel1.Controls.Add(this.label1);
            this.panel1.Controls.Add(this.label7);
            this.panel1.Controls.Add(this.label6);
            this.panel1.Controls.Add(this.btelvet);
            this.panel1.Controls.Add(this.btmentes);
            this.panel1.Controls.Add(this.txcity);
            this.panel1.Controls.Add(this.txphone);
            this.panel1.Controls.Add(this.txemail);
            this.panel1.Controls.Add(this.txusername);
            this.panel1.Controls.Add(this.txid);
            this.panel1.Controls.Add(this.label5);
            this.panel1.Controls.Add(this.label4);
            this.panel1.Controls.Add(this.label3);
            this.panel1.Controls.Add(this.label2);
            this.panel1.Controls.Add(this.lbazon);
            this.panel1.Location = new System.Drawing.Point(873, 96);
            this.panel1.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.panel1.Name = "panel1";
            this.panel1.Size = new System.Drawing.Size(364, 359);
            this.panel1.TabIndex = 5;
            // 
            // label7
            // 
            this.label7.AutoSize = true;
            this.label7.Location = new System.Drawing.Point(41, 280);
            this.label7.Margin = new System.Windows.Forms.Padding(4, 0, 4, 0);
            this.label7.Name = "label7";
            this.label7.Size = new System.Drawing.Size(53, 13);
            this.label7.TabIndex = 13;
            this.label7.Text = "Státusz:";
            // 
            // label6
            // 
            this.label6.AutoSize = true;
            this.label6.Location = new System.Drawing.Point(38, 253);
            this.label6.Margin = new System.Windows.Forms.Padding(4, 0, 4, 0);
            this.label6.Name = "label6";
            this.label6.Size = new System.Drawing.Size(44, 13);
            this.label6.TabIndex = 12;
            this.label6.Text = "Típus:";
            // 
            // btelvet
            // 
            this.btelvet.Location = new System.Drawing.Point(193, 307);
            this.btelvet.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.btelvet.Name = "btelvet";
            this.btelvet.Size = new System.Drawing.Size(100, 27);
            this.btelvet.TabIndex = 11;
            this.btelvet.Text = "Törlés";
            this.btelvet.UseVisualStyleBackColor = true;
            this.btelvet.Click += new System.EventHandler(this.btelvet_Click);
            // 
            // btmentes
            // 
            this.btmentes.Location = new System.Drawing.Point(46, 307);
            this.btmentes.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.btmentes.Name = "btmentes";
            this.btmentes.Size = new System.Drawing.Size(103, 23);
            this.btmentes.TabIndex = 10;
            this.btmentes.Text = "Mentés";
            this.btmentes.UseVisualStyleBackColor = true;
            this.btmentes.Click += new System.EventHandler(this.btmentes_Click_1);
            // 
            // txcity
            // 
            this.txcity.Location = new System.Drawing.Point(75, 227);
            this.txcity.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.txcity.MaxLength = 30;
            this.txcity.Name = "txcity";
            this.txcity.Size = new System.Drawing.Size(148, 20);
            this.txcity.TabIndex = 9;
            // 
            // txphone
            // 
            this.txphone.Location = new System.Drawing.Point(119, 198);
            this.txphone.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.txphone.MaxLength = 12;
            this.txphone.Name = "txphone";
            this.txphone.Size = new System.Drawing.Size(174, 20);
            this.txphone.TabIndex = 8;
            // 
            // txemail
            // 
            this.txemail.Location = new System.Drawing.Point(74, 136);
            this.txemail.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.txemail.MaxLength = 50;
            this.txemail.Name = "txemail";
            this.txemail.Size = new System.Drawing.Size(165, 20);
            this.txemail.TabIndex = 7;
            // 
            // txusername
            // 
            this.txusername.Location = new System.Drawing.Point(124, 106);
            this.txusername.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.txusername.MaxLength = 30;
            this.txusername.Name = "txusername";
            this.txusername.Size = new System.Drawing.Size(226, 20);
            this.txusername.TabIndex = 6;
            // 
            // label5
            // 
            this.label5.AutoSize = true;
            this.label5.Location = new System.Drawing.Point(30, 227);
            this.label5.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label5.Name = "label5";
            this.label5.Size = new System.Drawing.Size(43, 13);
            this.label5.TabIndex = 4;
            this.label5.Text = "Város:";
            // 
            // label4
            // 
            this.label4.AutoSize = true;
            this.label4.Location = new System.Drawing.Point(28, 201);
            this.label4.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label4.Name = "label4";
            this.label4.Size = new System.Drawing.Size(82, 13);
            this.label4.TabIndex = 3;
            this.label4.Text = "Telefonszám:";
            // 
            // label3
            // 
            this.label3.AutoSize = true;
            this.label3.Location = new System.Drawing.Point(27, 139);
            this.label3.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label3.Name = "label3";
            this.label3.Size = new System.Drawing.Size(41, 13);
            this.label3.TabIndex = 2;
            this.label3.Text = "Email:";
            // 
            // label2
            // 
            this.label2.AutoSize = true;
            this.label2.Location = new System.Drawing.Point(25, 109);
            this.label2.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label2.Name = "label2";
            this.label2.Size = new System.Drawing.Size(99, 13);
            this.label2.TabIndex = 1;
            this.label2.Text = "Felhasználónév:";
            // 
            // user_id
            // 
            this.user_id.HeaderText = "Azonosító";
            this.user_id.Name = "user_id";
            this.user_id.ReadOnly = true;
            this.user_id.Width = 70;
            // 
            // username
            // 
            this.username.HeaderText = "Felhasználónév";
            this.username.Name = "username";
            this.username.ReadOnly = true;
            this.username.Width = 150;
            // 
            // email
            // 
            this.email.HeaderText = "Email";
            this.email.Name = "email";
            this.email.ReadOnly = true;
            this.email.Width = 150;
            // 
            // password
            // 
            this.password.HeaderText = "Jelszó";
            this.password.Name = "password";
            this.password.ReadOnly = true;
            // 
            // phone
            // 
            this.phone.HeaderText = "Telefonszám";
            this.phone.Name = "phone";
            this.phone.ReadOnly = true;
            // 
            // city
            // 
            this.city.HeaderText = "Város";
            this.city.Name = "city";
            this.city.ReadOnly = true;
            // 
            // role
            // 
            this.role.HeaderText = "Típus";
            this.role.Name = "role";
            this.role.ReadOnly = true;
            this.role.Width = 50;
            // 
            // user_status
            // 
            this.user_status.HeaderText = "Státusz";
            this.user_status.Name = "user_status";
            this.user_status.ReadOnly = true;
            this.user_status.Width = 50;
            // 
            // txid
            // 
            this.txid.Location = new System.Drawing.Point(146, 74);
            this.txid.Margin = new System.Windows.Forms.Padding(5, 3, 5, 3);
            this.txid.MaxLength = 10;
            this.txid.Name = "txid";
            this.txid.Size = new System.Drawing.Size(107, 20);
            this.txid.TabIndex = 5;
            // 
            // lbazon
            // 
            this.lbazon.AutoSize = true;
            this.lbazon.Location = new System.Drawing.Point(29, 77);
            this.lbazon.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.lbazon.Name = "lbazon";
            this.lbazon.Size = new System.Drawing.Size(107, 13);
            this.lbazon.TabIndex = 0;
            this.lbazon.Text = "Ügyfél azonosító:";
            // 
            // label1
            // 
            this.label1.AutoSize = true;
            this.label1.Location = new System.Drawing.Point(27, 172);
            this.label1.Name = "label1";
            this.label1.Size = new System.Drawing.Size(46, 13);
            this.label1.TabIndex = 17;
            this.label1.Text = "Jelszó:";
            // 
            // txpassword
            // 
            this.txpassword.Location = new System.Drawing.Point(75, 169);
            this.txpassword.Name = "txpassword";
            this.txpassword.PasswordChar = '*';
            this.txpassword.Size = new System.Drawing.Size(169, 20);
            this.txpassword.TabIndex = 18;
            // 
            // cbrole
            // 
            this.cbrole.DropDownStyle = System.Windows.Forms.ComboBoxStyle.DropDownList;
            this.cbrole.FormattingEnabled = true;
            this.cbrole.Items.AddRange(new object[] {
            "admin",
            "user"});
            this.cbrole.Location = new System.Drawing.Point(89, 250);
            this.cbrole.Name = "cbrole";
            this.cbrole.Size = new System.Drawing.Size(121, 21);
            this.cbrole.TabIndex = 19;
            // 
            // cbstatus
            // 
            this.cbstatus.DropDownStyle = System.Windows.Forms.ComboBoxStyle.DropDownList;
            this.cbstatus.FormattingEnabled = true;
            this.cbstatus.Items.AddRange(new object[] {
            "active",
            "inactive"});
            this.cbstatus.Location = new System.Drawing.Point(101, 277);
            this.cbstatus.Name = "cbstatus";
            this.cbstatus.Size = new System.Drawing.Size(121, 21);
            this.cbstatus.TabIndex = 20;
            // 
            // label8
            // 
            this.label8.AutoSize = true;
            this.label8.Location = new System.Drawing.Point(6, 10);
            this.label8.Name = "label8";
            this.label8.Size = new System.Drawing.Size(56, 13);
            this.label8.TabIndex = 21;
            this.label8.Text = "Keresés:";
            // 
            // txsearch
            // 
            this.txsearch.Location = new System.Drawing.Point(68, 7);
            this.txsearch.Name = "txsearch";
            this.txsearch.Size = new System.Drawing.Size(269, 20);
            this.txsearch.TabIndex = 22;
            this.txsearch.TextChanged += new System.EventHandler(this.txsearch_TextChanged);
            // 
            // frmugyfel
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(7F, 13F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.ClientSize = new System.Drawing.Size(1266, 467);
            this.Controls.Add(this.groupBox1);
            this.Controls.Add(this.panel1);
            this.Controls.Add(this.dgadatok);
            this.Font = new System.Drawing.Font("Microsoft Sans Serif", 8.25F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(238)));
            this.Margin = new System.Windows.Forms.Padding(4, 3, 4, 3);
            this.Name = "frmugyfel";
            this.StartPosition = System.Windows.Forms.FormStartPosition.CenterScreen;
            this.Text = "Felhasználó adatok";
            ((System.ComponentModel.ISupportInitialize)(this.dgadatok)).EndInit();
            this.groupBox1.ResumeLayout(false);
            this.groupBox1.PerformLayout();
            this.panel1.ResumeLayout(false);
            this.panel1.PerformLayout();
            this.ResumeLayout(false);

        }

        #endregion
        private System.Windows.Forms.DataGridView dgadatok;
        private System.Windows.Forms.GroupBox groupBox1;
        private System.Windows.Forms.RadioButton rbmod;
        private System.Windows.Forms.RadioButton rbujfelvi;
        private System.Windows.Forms.Panel panel1;
        private System.Windows.Forms.Label label7;
        private System.Windows.Forms.Label label6;
        private System.Windows.Forms.Button btelvet;
        private System.Windows.Forms.Button btmentes;
        private System.Windows.Forms.TextBox txcity;
        private System.Windows.Forms.TextBox txphone;
        private System.Windows.Forms.TextBox txemail;
        private System.Windows.Forms.TextBox txusername;
        private System.Windows.Forms.Label label5;
        private System.Windows.Forms.Label label4;
        private System.Windows.Forms.Label label3;
        private System.Windows.Forms.Label label2;
        private System.Windows.Forms.DataGridViewTextBoxColumn user_id;
        private System.Windows.Forms.DataGridViewTextBoxColumn username;
        private System.Windows.Forms.DataGridViewTextBoxColumn email;
        private System.Windows.Forms.DataGridViewTextBoxColumn password;
        private System.Windows.Forms.DataGridViewTextBoxColumn phone;
        private System.Windows.Forms.DataGridViewTextBoxColumn city;
        private System.Windows.Forms.DataGridViewTextBoxColumn role;
        private System.Windows.Forms.DataGridViewTextBoxColumn user_status;
        private System.Windows.Forms.TextBox txpassword;
        private System.Windows.Forms.Label label1;
        private System.Windows.Forms.TextBox txid;
        private System.Windows.Forms.Label lbazon;
        private System.Windows.Forms.ComboBox cbstatus;
        private System.Windows.Forms.ComboBox cbrole;
        private System.Windows.Forms.TextBox txsearch;
        private System.Windows.Forms.Label label8;
    }
}