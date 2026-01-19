#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[110];
  int sepa_cnt = 0;
  scanf("%s",s);
  for (int i = 0; i < strlen(s); i++) {
	if (s[i] == '|') {
		sepa_cnt++;
	}
	if (sepa_cnt != 1 && s[i] != '|') {
		putchar(s[i]);
	}
  }
  puts("");
  return 0;
}
