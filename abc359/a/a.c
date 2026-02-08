#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n;
  int cnt = 0;
  char s[20];
  scanf("%d", &n);
  for (int i = 0; i <n;i++) {
	scanf("%s",s);
	if (strcmp(s,"Takahashi") == 0) {
		cnt++;
	}
  }
  printf("%d\n",cnt);
  return 0;
}
