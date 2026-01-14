#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[110];
  scanf("%s", s);
  int len = strlen(s);
  for (int i = 0; i < len-1; i++) {
	putchar(s[i]);
  }
  putchar('4');
  puts("");
  return 0;
}
