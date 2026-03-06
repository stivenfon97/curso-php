<?php

interface ReportInterface {
   public function generate(string $content): string;
}

class PDFReport implements ReportInterface {
   public function generate(string $content): string
   {
      return "Se crea pdf con el contenido: $content";
   }
}

class HTMLReport implements ReportInterface {
   public function generate(string $content): string
   {
      return "Se crea html con el contenido: $content";
   }
}

class Estimate {

   private ReportInterface $report;

   public function __construct(ReportInterface $report)
   {
      $this->report = $report;
   }

   public function process()
   {
      echo "Se genera la estimación <br>";
      echo $this->report->generate("Estimación de costos");
   }
}

$pdfReport = new PDFReport();
$htmlReport = new HTMLReport();

$estimate = new Estimate($htmlReport);
$estimate->process();