namespace Dealr
{
    partial class frmhirdetesek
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
            this.groupBox1 = new System.Windows.Forms.GroupBox();
            this.rbmod = new System.Windows.Forms.RadioButton();
            this.panel1 = new System.Windows.Forms.Panel();
            this.txSearch = new System.Windows.Forms.TextBox();
            this.label10 = new System.Windows.Forms.Label();
            this.cbCategory = new System.Windows.Forms.ComboBox();
            this.label9 = new System.Windows.Forms.Label();
            this.cbUser = new System.Windows.Forms.ComboBox();
            this.label8 = new System.Windows.Forms.Label();
            this.txviewcount = new System.Windows.Forms.TextBox();
            this.txstatus = new System.Windows.Forms.TextBox();
            this.txcity = new System.Windows.Forms.TextBox();
            this.label7 = new System.Windows.Forms.Label();
            this.label6 = new System.Windows.Forms.Label();
            this.btelvet = new System.Windows.Forms.Button();
            this.btmentes = new System.Windows.Forms.Button();
            this.txprice = new System.Windows.Forms.TextBox();
            this.txdescription = new System.Windows.Forms.TextBox();
            this.txtitle = new System.Windows.Forms.TextBox();
            this.txadid = new System.Windows.Forms.TextBox();
            this.label5 = new System.Windows.Forms.Label();
            this.label4 = new System.Windows.Forms.Label();
            this.label3 = new System.Windows.Forms.Label();
            this.label2 = new System.Windows.Forms.Label();
            this.label1 = new System.Windows.Forms.Label();
            this.dgadatok = new System.Windows.Forms.DataGridView();
            this.ad_id = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.username = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.category_name = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.title = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.description = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.price = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.city = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.status = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.view_count = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.groupBox1.SuspendLayout();
            this.panel1.SuspendLayout();
            ((System.ComponentModel.ISupportInitialize)(this.dgadatok)).BeginInit();
            this.SuspendLayout();
            // 
            // groupBox1
            // 
            this.groupBox1.Controls.Add(this.txSearch);
            this.groupBox1.Controls.Add(this.label10);
            this.groupBox1.Controls.Add(this.rbmod);
            this.groupBox1.Location = new System.Drawing.Point(1076, 12);
            this.groupBox1.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.groupBox1.Name = "groupBox1";
            this.groupBox1.Padding = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.groupBox1.Size = new System.Drawing.Size(343, 68);
            this.groupBox1.TabIndex = 9;
            this.groupBox1.TabStop = false;
            // 
            // rbmod
            // 
            this.rbmod.AutoSize = true;
            this.rbmod.Location = new System.Drawing.Point(2, 10);
            this.rbmod.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.rbmod.Name = "rbmod";
            this.rbmod.Size = new System.Drawing.Size(84, 17);
            this.rbmod.TabIndex = 1;
            this.rbmod.TabStop = true;
            this.rbmod.Text = "Módosítás";
            this.rbmod.UseVisualStyleBackColor = true;
            this.rbmod.CheckedChanged += new System.EventHandler(this.rbmod_CheckedChanged_1);
            // 
            // panel1
            // 
            this.panel1.Controls.Add(this.cbCategory);
            this.panel1.Controls.Add(this.label9);
            this.panel1.Controls.Add(this.cbUser);
            this.panel1.Controls.Add(this.label8);
            this.panel1.Controls.Add(this.txviewcount);
            this.panel1.Controls.Add(this.txstatus);
            this.panel1.Controls.Add(this.txcity);
            this.panel1.Controls.Add(this.label7);
            this.panel1.Controls.Add(this.label6);
            this.panel1.Controls.Add(this.btelvet);
            this.panel1.Controls.Add(this.btmentes);
            this.panel1.Controls.Add(this.txprice);
            this.panel1.Controls.Add(this.txdescription);
            this.panel1.Controls.Add(this.txtitle);
            this.panel1.Controls.Add(this.txadid);
            this.panel1.Controls.Add(this.label5);
            this.panel1.Controls.Add(this.label4);
            this.panel1.Controls.Add(this.label3);
            this.panel1.Controls.Add(this.label2);
            this.panel1.Controls.Add(this.label1);
            this.panel1.Location = new System.Drawing.Point(1076, 86);
            this.panel1.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.panel1.Name = "panel1";
            this.panel1.Size = new System.Drawing.Size(343, 332);
            this.panel1.TabIndex = 8;
            // 
            // txSearch
            // 
            this.txSearch.Location = new System.Drawing.Point(71, 42);
            this.txSearch.Name = "txSearch";
            this.txSearch.Size = new System.Drawing.Size(232, 20);
            this.txSearch.TabIndex = 22;
            this.txSearch.TextChanged += new System.EventHandler(this.txSearch_TextChanged);
            // 
            // label10
            // 
            this.label10.AutoSize = true;
            this.label10.Location = new System.Drawing.Point(6, 42);
            this.label10.Name = "label10";
            this.label10.Size = new System.Drawing.Size(56, 13);
            this.label10.TabIndex = 21;
            this.label10.Text = "Keresés:";
            // 
            // cbCategory
            // 
            this.cbCategory.DropDownStyle = System.Windows.Forms.ComboBoxStyle.DropDownList;
            this.cbCategory.FormattingEnabled = true;
            this.cbCategory.Location = new System.Drawing.Point(88, 75);
            this.cbCategory.Name = "cbCategory";
            this.cbCategory.Size = new System.Drawing.Size(121, 21);
            this.cbCategory.TabIndex = 11;
            // 
            // label9
            // 
            this.label9.AutoSize = true;
            this.label9.Location = new System.Drawing.Point(16, 51);
            this.label9.Margin = new System.Windows.Forms.Padding(6, 0, 6, 0);
            this.label9.Name = "label9";
            this.label9.Size = new System.Drawing.Size(78, 13);
            this.label9.TabIndex = 20;
            this.label9.Text = "Felhasználó:";
            // 
            // cbUser
            // 
            this.cbUser.DropDownStyle = System.Windows.Forms.ComboBoxStyle.DropDownList;
            this.cbUser.FormattingEnabled = true;
            this.cbUser.Location = new System.Drawing.Point(103, 48);
            this.cbUser.Name = "cbUser";
            this.cbUser.Size = new System.Drawing.Size(121, 21);
            this.cbUser.TabIndex = 10;
            // 
            // label8
            // 
            this.label8.AutoSize = true;
            this.label8.Location = new System.Drawing.Point(14, 243);
            this.label8.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label8.Name = "label8";
            this.label8.Size = new System.Drawing.Size(94, 13);
            this.label8.TabIndex = 18;
            this.label8.Text = "Megtekintések:";
            // 
            // txviewcount
            // 
            this.txviewcount.Location = new System.Drawing.Point(110, 243);
            this.txviewcount.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.txviewcount.MaxLength = 10;
            this.txviewcount.Name = "txviewcount";
            this.txviewcount.Size = new System.Drawing.Size(67, 20);
            this.txviewcount.TabIndex = 17;
            // 
            // txstatus
            // 
            this.txstatus.Location = new System.Drawing.Point(71, 193);
            this.txstatus.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.txstatus.MaxLength = 10;
            this.txstatus.Name = "txstatus";
            this.txstatus.Size = new System.Drawing.Size(122, 20);
            this.txstatus.TabIndex = 16;
            // 
            // txcity
            // 
            this.txcity.Location = new System.Drawing.Point(68, 217);
            this.txcity.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.txcity.MaxLength = 30;
            this.txcity.Name = "txcity";
            this.txcity.Size = new System.Drawing.Size(130, 20);
            this.txcity.TabIndex = 15;
            // 
            // label7
            // 
            this.label7.AutoSize = true;
            this.label7.Location = new System.Drawing.Point(14, 196);
            this.label7.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label7.Name = "label7";
            this.label7.Size = new System.Drawing.Size(53, 13);
            this.label7.TabIndex = 13;
            this.label7.Text = "Státusz:";
            // 
            // label6
            // 
            this.label6.AutoSize = true;
            this.label6.Location = new System.Drawing.Point(14, 218);
            this.label6.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label6.Name = "label6";
            this.label6.Size = new System.Drawing.Size(43, 13);
            this.label6.TabIndex = 12;
            this.label6.Text = "Város:";
            // 
            // btelvet
            // 
            this.btelvet.Location = new System.Drawing.Point(210, 275);
            this.btelvet.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.btelvet.Name = "btelvet";
            this.btelvet.Size = new System.Drawing.Size(117, 27);
            this.btelvet.TabIndex = 11;
            this.btelvet.Text = "Törlés";
            this.btelvet.UseVisualStyleBackColor = true;
            this.btelvet.Click += new System.EventHandler(this.btelvet_Click);
            // 
            // btmentes
            // 
            this.btmentes.Location = new System.Drawing.Point(38, 275);
            this.btmentes.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.btmentes.Name = "btmentes";
            this.btmentes.Size = new System.Drawing.Size(120, 23);
            this.btmentes.TabIndex = 10;
            this.btmentes.Text = "Mentés";
            this.btmentes.UseVisualStyleBackColor = true;
            this.btmentes.Click += new System.EventHandler(this.btmentes_Click_1);
            // 
            // txprice
            // 
            this.txprice.Location = new System.Drawing.Point(46, 164);
            this.txprice.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.txprice.MaxLength = 30;
            this.txprice.Name = "txprice";
            this.txprice.Size = new System.Drawing.Size(89, 20);
            this.txprice.TabIndex = 9;
            // 
            // txdescription
            // 
            this.txdescription.Location = new System.Drawing.Point(71, 141);
            this.txdescription.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.txdescription.MaxLength = 300000;
            this.txdescription.Name = "txdescription";
            this.txdescription.Size = new System.Drawing.Size(202, 20);
            this.txdescription.TabIndex = 8;
            // 
            // txtitle
            // 
            this.txtitle.Location = new System.Drawing.Point(51, 107);
            this.txtitle.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.txtitle.MaxLength = 30000;
            this.txtitle.Name = "txtitle";
            this.txtitle.Size = new System.Drawing.Size(192, 20);
            this.txtitle.TabIndex = 7;
            // 
            // txadid
            // 
            this.txadid.Location = new System.Drawing.Point(88, 22);
            this.txadid.Margin = new System.Windows.Forms.Padding(6, 3, 6, 3);
            this.txadid.MaxLength = 10;
            this.txadid.Name = "txadid";
            this.txadid.Size = new System.Drawing.Size(47, 20);
            this.txadid.TabIndex = 5;
            // 
            // label5
            // 
            this.label5.AutoSize = true;
            this.label5.Location = new System.Drawing.Point(18, 167);
            this.label5.Margin = new System.Windows.Forms.Padding(6, 0, 6, 0);
            this.label5.Name = "label5";
            this.label5.Size = new System.Drawing.Size(23, 13);
            this.label5.TabIndex = 4;
            this.label5.Text = "Ár:";
            // 
            // label4
            // 
            this.label4.AutoSize = true;
            this.label4.Location = new System.Drawing.Point(16, 141);
            this.label4.Margin = new System.Windows.Forms.Padding(6, 0, 6, 0);
            this.label4.Name = "label4";
            this.label4.Size = new System.Drawing.Size(47, 13);
            this.label4.TabIndex = 3;
            this.label4.Text = "Leírás:";
            // 
            // label3
            // 
            this.label3.AutoSize = true;
            this.label3.Location = new System.Drawing.Point(16, 107);
            this.label3.Margin = new System.Windows.Forms.Padding(6, 0, 6, 0);
            this.label3.Name = "label3";
            this.label3.Size = new System.Drawing.Size(34, 13);
            this.label3.TabIndex = 2;
            this.label3.Text = "Név:";
            // 
            // label2
            // 
            this.label2.AutoSize = true;
            this.label2.Location = new System.Drawing.Point(14, 77);
            this.label2.Margin = new System.Windows.Forms.Padding(6, 0, 6, 0);
            this.label2.Name = "label2";
            this.label2.Size = new System.Drawing.Size(65, 13);
            this.label2.TabIndex = 1;
            this.label2.Text = "Kategória:";
            // 
            // label1
            // 
            this.label1.AutoSize = true;
            this.label1.Location = new System.Drawing.Point(18, 25);
            this.label1.Margin = new System.Windows.Forms.Padding(6, 0, 6, 0);
            this.label1.Name = "label1";
            this.label1.Size = new System.Drawing.Size(68, 13);
            this.label1.TabIndex = 0;
            this.label1.Text = "Azonosító:";
            // 
            // dgadatok
            // 
            this.dgadatok.ColumnHeadersHeightSizeMode = System.Windows.Forms.DataGridViewColumnHeadersHeightSizeMode.AutoSize;
            this.dgadatok.Columns.AddRange(new System.Windows.Forms.DataGridViewColumn[] {
            this.ad_id,
            this.username,
            this.category_name,
            this.title,
            this.description,
            this.price,
            this.city,
            this.status,
            this.view_count});
            this.dgadatok.Location = new System.Drawing.Point(13, 11);
            this.dgadatok.Margin = new System.Windows.Forms.Padding(2);
            this.dgadatok.Name = "dgadatok";
            this.dgadatok.RowHeadersWidth = 51;
            this.dgadatok.Size = new System.Drawing.Size(1055, 407);
            this.dgadatok.TabIndex = 7;
            this.dgadatok.CellClick += new System.Windows.Forms.DataGridViewCellEventHandler(this.dgadatok_CellClick_1);
            // 
            // ad_id
            // 
            this.ad_id.DataPropertyName = "ad_id";
            this.ad_id.HeaderText = "Hirdetés Azonosító";
            this.ad_id.MaxInputLength = 10;
            this.ad_id.Name = "ad_id";
            this.ad_id.ReadOnly = true;
            this.ad_id.Width = 70;
            // 
            // username
            // 
            this.username.DataPropertyName = "username";
            this.username.HeaderText = "Felhasználó";
            this.username.MaxInputLength = 10;
            this.username.Name = "username";
            this.username.ReadOnly = true;
            this.username.Width = 130;
            // 
            // category_name
            // 
            this.category_name.DataPropertyName = "category_name";
            this.category_name.HeaderText = "Kategória";
            this.category_name.MaxInputLength = 10;
            this.category_name.Name = "category_name";
            this.category_name.ReadOnly = true;
            this.category_name.Width = 120;
            // 
            // title
            // 
            this.title.DataPropertyName = "title";
            this.title.HeaderText = "Név";
            this.title.Name = "title";
            this.title.ReadOnly = true;
            this.title.Width = 150;
            // 
            // description
            // 
            this.description.DataPropertyName = "description";
            this.description.HeaderText = "Leírás";
            this.description.Name = "description";
            this.description.ReadOnly = true;
            this.description.Width = 150;
            // 
            // price
            // 
            this.price.DataPropertyName = "price";
            this.price.HeaderText = "Ár";
            this.price.MaxInputLength = 12;
            this.price.Name = "price";
            this.price.ReadOnly = true;
            // 
            // city
            // 
            this.city.DataPropertyName = "city";
            this.city.HeaderText = "Város";
            this.city.MaxInputLength = 10;
            this.city.Name = "city";
            this.city.ReadOnly = true;
            this.city.Width = 75;
            // 
            // status
            // 
            this.status.DataPropertyName = "status";
            this.status.HeaderText = "Státusz";
            this.status.MaxInputLength = 30;
            this.status.Name = "status";
            this.status.ReadOnly = true;
            // 
            // view_count
            // 
            this.view_count.DataPropertyName = "view_count";
            this.view_count.HeaderText = "Megtekintések";
            this.view_count.MaxInputLength = 10;
            this.view_count.Name = "view_count";
            this.view_count.ReadOnly = true;
            // 
            // frmhirdetesek
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(7F, 13F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.ClientSize = new System.Drawing.Size(1446, 437);
            this.Controls.Add(this.groupBox1);
            this.Controls.Add(this.panel1);
            this.Controls.Add(this.dgadatok);
            this.Font = new System.Drawing.Font("Microsoft Sans Serif", 8.25F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(238)));
            this.Margin = new System.Windows.Forms.Padding(4, 3, 4, 3);
            this.Name = "frmhirdetesek";
            this.Text = "frmhirdetesek";
            this.groupBox1.ResumeLayout(false);
            this.groupBox1.PerformLayout();
            this.panel1.ResumeLayout(false);
            this.panel1.PerformLayout();
            ((System.ComponentModel.ISupportInitialize)(this.dgadatok)).EndInit();
            this.ResumeLayout(false);

        }

        #endregion

        private System.Windows.Forms.GroupBox groupBox1;
        private System.Windows.Forms.RadioButton rbmod;
        private System.Windows.Forms.Panel panel1;
        private System.Windows.Forms.TextBox txstatus;
        private System.Windows.Forms.TextBox txcity;
        private System.Windows.Forms.Label label7;
        private System.Windows.Forms.Label label6;
        private System.Windows.Forms.Button btelvet;
        private System.Windows.Forms.Button btmentes;
        private System.Windows.Forms.TextBox txprice;
        private System.Windows.Forms.TextBox txdescription;
        private System.Windows.Forms.TextBox txtitle;
        private System.Windows.Forms.TextBox txadid;
        private System.Windows.Forms.Label label5;
        private System.Windows.Forms.Label label4;
        private System.Windows.Forms.Label label3;
        private System.Windows.Forms.Label label2;
        private System.Windows.Forms.Label label1;
        private System.Windows.Forms.DataGridView dgadatok;
        private System.Windows.Forms.Label label8;
        private System.Windows.Forms.TextBox txviewcount;
        private System.Windows.Forms.Label label9;
        private System.Windows.Forms.ComboBox cbUser;
        private System.Windows.Forms.ComboBox cbCategory;
        private System.Windows.Forms.DataGridViewTextBoxColumn ad_id;
        private System.Windows.Forms.DataGridViewTextBoxColumn username;
        private System.Windows.Forms.DataGridViewTextBoxColumn category_name;
        private System.Windows.Forms.DataGridViewTextBoxColumn title;
        private System.Windows.Forms.DataGridViewTextBoxColumn description;
        private System.Windows.Forms.DataGridViewTextBoxColumn price;
        private System.Windows.Forms.DataGridViewTextBoxColumn city;
        private System.Windows.Forms.DataGridViewTextBoxColumn status;
        private System.Windows.Forms.DataGridViewTextBoxColumn view_count;
        private System.Windows.Forms.TextBox txSearch;
        private System.Windows.Forms.Label label10;
    }
}